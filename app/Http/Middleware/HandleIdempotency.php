<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use App\Models\IdempotencyKey;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleIdempotency
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');
        $user = $request->user();

        if (! $key || ! $user) {
            return $next($request);
        }

        $requestHash = hash('sha256', $request->method() . '|' . $request->path() . '|' . $request->getContent());

        $existing = IdempotencyKey::where('user_id', $user->id)
            ->where('key', $key)
            ->first();

        if ($existing) {
            if ($existing->expires_at && $existing->expires_at->isPast()) {
                $existing->delete();
            } else {
                return $this->handleExisting($existing, $requestHash);
            }
        }

        try {
            $record = IdempotencyKey::create([
                'user_id' => $user->id,
                'key' => $key,
                'request_hash' => $requestHash,
                'status' => 'processing',
                'expires_at' => now()->addHours(24),
            ]);
        } catch (QueryException) {
            $existing = IdempotencyKey::where('user_id', $user->id)
                ->where('key', $key)
                ->firstOrFail();

            return $this->handleExisting($existing, $requestHash);
        }

        try {
            $response = $next($request);

            // Do not cache 5xx errors so clients can safely retry transient server/storage failures.
            if ($response->getStatusCode() >= 500) {
                $record->delete();

                return $response;
            }

            $decodedBody = json_decode($response->getContent() ?: '{}', true);
            $record->update([
                'status' => 'completed',
                'response_status' => $response->getStatusCode(),
                'response_body' => is_array($decodedBody) ? $decodedBody : ['raw' => $response->getContent()],
            ]);

            return $response;
        } catch (\Throwable $e) {
            $record->delete();
            throw $e;
        }
    }

    private function handleExisting(IdempotencyKey $existing, string $requestHash): Response
    {
        if ($existing->request_hash !== $requestHash) {
            throw new ApiException(
                'IDEMPOTENCY_KEY_REUSED',
                'Idempotency-Key đã được dùng cho một request khác.',
                422
            );
        }

        if ($existing->status === 'processing') {
            throw new ApiException(
                'REQUEST_IN_PROGRESS',
                'Request trùng lặp đang được xử lý.',
                409
            );
        }

        return response()
            ->json($existing->response_body ?? [], $existing->response_status ?? 200)
            ->header('Idempotent-Replay', 'true');
    }
}
