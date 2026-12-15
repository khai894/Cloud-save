<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DashboardAdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('crown_of_ash.admin_auth_enabled', false)) {
            return $next($request);
        }

        $expectedUser = (string) config('crown_of_ash.admin_user', 'admin');
        $expectedPass = (string) config('crown_of_ash.admin_password', 'crownofash');

        $providedUser = (string) $request->getUser();
        $providedPass = (string) $request->getPassword();

        if (! hash_equals($expectedUser, $providedUser) || ! hash_equals($expectedPass, $providedPass)) {
            return response('Unauthorized — Admin Console requires credentials.', 401, [
                'WWW-Authenticate' => 'Basic realm="Crown of Ash Admin Console"',
            ]);
        }

        return $next($request);
    }
}
