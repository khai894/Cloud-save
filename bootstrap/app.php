<?php

use App\Http\Middleware\AssignRequestId;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
        $middleware->prependToGroup('api', AssignRequestId::class);
        $middleware->prependToGroup('web', AssignRequestId::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $requestId = static fn (Request $request): string => (string) (
            $request->attributes->get('request_id')
            ?? $request->header('X-Request-Id')
            ?? Str::uuid()
        );

        $exceptions->render(function (AuthenticationException $e, Request $request) use ($requestId) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'UNAUTHENTICATED',
                        'message' => 'Token xác thực không hợp lệ hoặc đã hết hạn.',
                        'details' => (object) [],
                    ],
                    'request_id' => $requestId($request),
                ], 401);
            }
        });

        $exceptions->render(function (ThrottleRequestsException $e, Request $request) use ($requestId) {
            if ($request->is('api/*') || $request->expectsJson()) {
                $headers = $e->getHeaders();
                $retryAfter = $headers['Retry-After'] ?? 60;

                return response()->json([
                    'error' => [
                        'code' => 'RATE_LIMITED',
                        'message' => 'Bạn đã gửi quá nhiều request. Vui lòng thử lại sau.',
                        'details' => ['retry_after' => (int) $retryAfter],
                    ],
                    'request_id' => $requestId($request),
                ], 429, $headers);
            }
        });

        $exceptions->render(function (ValidationException $e, Request $request) use ($requestId) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'VALIDATION_FAILED',
                        'message' => 'Dữ liệu gửi lên không hợp lệ.',
                        'details' => ['errors' => $e->errors()],
                    ],
                    'request_id' => $requestId($request),
                ], 422);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) use ($requestId) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'NOT_FOUND',
                        'message' => 'Không tìm thấy tài nguyên yêu cầu.',
                        'details' => (object) [],
                    ],
                    'request_id' => $requestId($request),
                ], 404);
            }
        });
    })->create();
