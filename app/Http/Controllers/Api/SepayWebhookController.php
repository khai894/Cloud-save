<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\OrderPaidMail;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SepayWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $expectedKey = trim((string) config('sepay.webhook_api_key', ''));
        if ($expectedKey === '') {
            Log::error('SePay webhook rejected: SEPAY_WEBHOOK_API_KEY is not configured.');

            return response()->json([
                'success' => false,
                'message' => 'SePay webhook key is not configured on server.',
            ], 503);
        }

        $authHeader = (string) $request->header('Authorization', '');
        if (! preg_match('/^Apikey\s+(.+)$/i', $authHeader, $matches)) {
            return response()->json([
                'success' => false,
                'message' => 'Missing or invalid SePay Apikey header.',
            ], 401);
        }

        if (! hash_equals($expectedKey, trim($matches[1]))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid SePay API key.',
            ], 401);
        }

        $payload = $request->all();

        // Only process incoming bank transfers
        if (($payload['transferType'] ?? null) !== 'in') {
            return response()->json(['success' => true, 'ignored' => 'not_money_in']);
        }

        $txId = isset($payload['id']) ? (int) $payload['id'] : null;
        $amount = isset($payload['transferAmount']) ? (int) $payload['transferAmount'] : 0;

        if ($amount <= 0) {
            return response()->json(['success' => true, 'ignored' => 'zero_amount']);
        }

        return $this->processIncomingTransfer($payload, $txId, $amount);
    }

    public function processIncomingTransfer(array $payload, ?int $txId, int $amount): JsonResponse
    {
        if ($txId !== null && Order::where('sepay_transaction_id', $txId)->exists()) {
            return response()->json(['success' => true, 'duplicate' => true]);
        }

        $orderCode = $this->extractOrderCode($payload);
        if (! $orderCode) {
            Log::info('SePay webhook received without matching order code', [
                'tx_id' => $txId,
                'content' => $payload['content'] ?? null,
            ]);

            return response()->json(['success' => true, 'matched' => false]);
        }

        $paidOrder = null;

        $result = DB::transaction(function () use ($orderCode, $txId, $amount, $payload, &$paidOrder) {
            $order = Order::where('order_code', $orderCode)->lockForUpdate()->first();

            if (! $order) {
                return ['matched' => false];
            }

            if ($txId !== null && $order->sepay_transaction_id === $txId) {
                return ['duplicate' => true, 'order_code' => $order->order_code, 'status' => $order->status];
            }

            if ($order->status === 'paid') {
                return ['already_paid' => true, 'order_code' => $order->order_code, 'status' => $order->status];
            }

            $newPaidAmount = $order->paid_amount + $amount;
            $isFullyPaid = $newPaidAmount >= $order->total_vnd;

            $order->update([
                'paid_amount' => $newPaidAmount,
                'status' => $isFullyPaid ? 'paid' : 'underpaid',
                'sepay_transaction_id' => $txId,
                'sepay_reference_code' => isset($payload['referenceCode']) ? (string) $payload['referenceCode'] : null,
                'sepay_gateway' => isset($payload['gateway']) ? (string) $payload['gateway'] : null,
                'sepay_payload' => $payload,
                'paid_at' => $isFullyPaid ? now() : null,
            ]);

            if ($isFullyPaid) {
                $paidOrder = $order->fresh();
            }

            return [
                'matched' => true,
                'order_code' => $order->order_code,
                'status' => $order->status,
                'paid_amount' => $order->paid_amount,
            ];
        });

        if ($paidOrder && ! empty($paidOrder->email)) {
            try {
                Mail::to($paidOrder->email)->queue(new OrderPaidMail($paidOrder));
            } catch (\Throwable $e) {
                Log::warning('Failed to queue OrderPaidMail', [
                    'order_code' => $paidOrder->order_code,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return response()->json(array_merge(['success' => true], $result));
    }

    private function extractOrderCode(array $payload): ?string
    {
        $prefix = preg_quote(strtoupper((string) config('sepay.order_prefix', 'COA')), '/');
        $pattern = "/\b({$prefix}[A-Z0-9]{6,24})\b/i";

        foreach (['code', 'content', 'description'] as $field) {
            $val = (string) ($payload[$field] ?? '');
            if ($val !== '' && preg_match($pattern, $val, $m)) {
                return strtoupper($m[1]);
            }
        }

        return null;
    }
}
