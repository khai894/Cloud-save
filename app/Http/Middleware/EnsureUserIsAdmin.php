<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'UNAUTHENTICATED',
                        'message' => 'Yêu cầu đăng nhập tài khoản quản trị.',
                        'details' => (object) [],
                    ],
                ], 401);
            }

            return redirect()->route('admin.login');
        }

        if (! $user->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'FORBIDDEN',
                        'message' => 'Tài khoản không có quyền truy cập khu vực quản trị.',
                        'details' => (object) [],
                    ],
                ], 403);
            }

            abort(403, 'Bạn không có quyền truy cập trang quản trị.');
        }

        return $next($request);
    }
}
