<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use App\Models\TamperLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class VerifyHmacSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $this->isInCooldown($user->id)) {
            throw new ApiException(
                'ACCOUNT_COOLDOWN',
                'Tài khoản tạm thời bị khóa ghi save do phát hiện nhiều hành vi bất thường.',
                403
            );
        }

        $timestamp = $request->header('X-Timestamp');
        $idempotencyKey = $request->header('Idempotency-Key');
        $signature = $request->header('X-Signature');

        if (! $timestamp || ! $idempotencyKey || ! $signature) {
            throw new ApiException(
                'MISSING_HEADER',
                'Thiếu header xác thực (X-Timestamp, Idempotency-Key, X-Signature).',
                400
            );
        }

        if (strlen((string) $idempotencyKey) > 64) {
            throw new ApiException(
                'VALIDATION_FAILED',
                'Idempotency-Key không được vượt quá 64 ký tự.',
                422
            );
        }

        if (! ctype_digit((string) $timestamp)) {
            $this->logTamper($request, 'Stale Timestamp', 'REPLAY_DETECTED', 'high');
            throw new ApiException('REPLAY_DETECTED', 'X-Timestamp không hợp lệ.', 403);
        }

        $window = (int) config('crown_of_ash.timestamp_window_seconds', 60);
        if (abs(time() - (int) $timestamp) > $window) {
            $this->logTamper($request, 'Stale Timestamp', 'REPLAY_DETECTED', 'high');
            throw new ApiException('REPLAY_DETECTED', 'Request đã hết hạn hoặc sai lệch thời gian.', 403);
        }

        $token = $user?->currentAccessToken();
        $encryptedSecret = $token?->session_secret_encrypted ?? null;

        if (! $encryptedSecret) {
            throw new ApiException('UNAUTHENTICATED', 'Phiên đăng nhập không có session_secret.', 401);
        }

        $secret = Crypt::decryptString($encryptedSecret);
        $rawBody = $request->getContent();
        $bodyHash = hash('sha256', $rawBody);
        $path = '/' . ltrim($request->path(), '/');

        $signingString = implode("\n", [
            strtoupper($request->method()),
            $path,
            $timestamp,
            $idempotencyKey,
            $bodyHash,
        ]);

        $expectedSignature = hash_hmac('sha256', $signingString, $secret);

        if (! hash_equals($expectedSignature, strtolower((string) $signature))) {
            $this->logTamper($request, 'Invalid HMAC', 'INVALID_SIGNATURE', 'high');
            throw new ApiException('INVALID_SIGNATURE', 'Chữ ký HMAC không hợp lệ.', 403);
        }

        return $next($request);
    }

    private function isInCooldown(int $userId): bool
    {
        if (! config('crown_of_ash.cooldown_enabled', true)) {
            return false;
        }

        try {
            return Cache::has("coa:cooldown:{$userId}");
        } catch (\Throwable) {
            return false;
        }
    }

    private function logTamper(Request $request, string $reason, string $ruleCode, string $severity): void
    {
        $userId = $request->user()?->id;

        TamperLog::create([
            'user_id' => $userId,
            'slot_name' => $request->route('slot'),
            'reason' => $reason,
            'rule_code' => $ruleCode,
            'severity' => $severity,
            'action_taken' => 'blocked',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250),
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            'payload_snippet' => Str::limit($request->getContent(), 1000),
        ]);

        if ($userId && $severity === 'high' && config('crown_of_ash.cooldown_enabled', true)) {
            $threshold = (int) config('crown_of_ash.cooldown_threshold', 5);
            $windowMinutes = (int) config('crown_of_ash.cooldown_window_minutes', 10);
            $cooldownMinutes = (int) config('crown_of_ash.cooldown_duration_minutes', 15);

            $recentCount = TamperLog::where('user_id', $userId)
                ->where('severity', 'high')
                ->where('created_at', '>=', now()->subMinutes($windowMinutes))
                ->count();

            if ($recentCount >= $threshold) {
                try {
                    Cache::put("coa:cooldown:{$userId}", true, now()->addMinutes($cooldownMinutes));
                } catch (\Throwable) {
                    // Ignore cache errors
                }
            }
        }
    }
}
