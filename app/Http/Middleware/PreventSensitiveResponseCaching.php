<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventSensitiveResponseCaching
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is(
            'security',
            'user/confirm-password',
            'user/two-factor*',
            'user/confirmed-two-factor-authentication',
            'two-factor-challenge'
        )) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, private');
            $response->headers->set('Pragma', 'no-cache');
        }

        return $response;
    }
}
