<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseVerifier;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Cookie;

class VerifyCsrfToken extends BaseVerifier
{
    // Set XSRF-TOKEN cookie as HttpOnly since we read CSRF from the meta tag, not from JS
    protected function addCookieToResponse($request, $response)
    {
        $config = config('session');

        if ($response instanceof Response) {
            $response->headers->setCookie(
                new Cookie(
                    'XSRF-TOKEN',
                    $request->session()->token(),
                    $this->availableAt(60 * $config['lifetime']),
                    $config['path'],
                    $config['domain'],
                    $config['secure'],
                    true,
                    false,
                    $config['same_site'] ?? null,
                )
            );
        }

        return $response;
    }
}
