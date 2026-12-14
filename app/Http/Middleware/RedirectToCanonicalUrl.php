<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permanently redirect duplicate spellings of a URL ("/index.php/layanan", "/layanan/")
 * to the one clean address, so search engines index each page exactly once.
 */
class RedirectToCanonicalUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        $path = (string) parse_url($request->getRequestUri(), PHP_URL_PATH);
        $cleanPath = $this->cleanPath($path);

        if ($cleanPath === $path) {
            return $next($request);
        }

        $query = $request->getQueryString();

        return redirect()->to($request->getSchemeAndHttpHost().$cleanPath.($query !== null ? '?'.$query : ''), 301);
    }

    private function cleanPath(string $path): string
    {
        $path = (string) preg_replace('#^/index\.php(?=/|$)#i', '', $path);
        $path = (string) preg_replace('#/{2,}#', '/', $path);
        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }
}
