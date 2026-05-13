<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * This controller contains a DELIBERATELY vulnerable redirect.
 *
 * TODO
 * - detect it during ZAP scan
 * - fix it with domain validation
 */
class RedirectController extends Controller
{
    public function vulnerableRedirect(Request $request)
    {
        $url = $request->query('url', '/');

        $parsed  = parse_url($url);
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        if (isset($parsed['host']) && $parsed['host'] !== $appHost) {
            return redirect('/');
        }

        return redirect($url);
    }
}
