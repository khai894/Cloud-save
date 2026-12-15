<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LimitPayloadSize
{
    public function handle(Request $request, Closure $next): Response
    {
        $maxBytes = ((int) config('crown_of_ash.max_payload_kb', 256)) * 1024;
        $contentLength = (int) $request->header('Content-Length', 0);

        if ($contentLength > $maxBytes || strlen($request->getContent()) > $maxBytes) {
            throw new ApiException(
                'PAYLOAD_TOO_LARGE',
                'Dung lượng payload vượt quá giới hạn cho phép.',
                413
            );
        }

        return $next($request);
    }
}
