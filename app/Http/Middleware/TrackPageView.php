<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    private const BOT_PATTERN = '/(bot|crawl|spider|slurp|mediapartners|facebookexternalhit|bingpreview|lighthouse|headlesschrome|curl|wget|python|go-http-client|scrapy|ahrefs|semrush|mj12bot|dotbot|yandex|baidu|duckduckbot|petalbot|bytespider)/i';

    /**
     * Handle an incoming request and record anonymous page views for public HTML responses.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            PageView::query()->create([
                'path' => '/'.ltrim($request->path(), '/'),
                'route_name' => $request->route()?->getName(),
                'referrer_host' => $this->extractReferrerHost($request),
                'device' => $this->detectDevice((string) $request->userAgent()),
                'visitor_hash' => self::visitorHash($request),
                'created_at' => now(),
            ]);
        }

        return $response;
    }

    /**
     * Compute a daily-rotating anonymous visitor hash without storing raw IP addresses.
     */
    public static function visitorHash(Request $request): string
    {
        return hash('sha256', implode('|', [
            (string) $request->ip(),
            (string) $request->userAgent(),
            now()->toDateString(),
            (string) config('app.key'),
        ]));
    }

    /**
     * Determine whether the given request/response pair should be recorded.
     */
    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        $statusCode = $response->getStatusCode();

        if ($statusCode < 200 || $statusCode >= 300) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');

        if (! str_contains($contentType, 'text/html')) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'livewire', 'livewire/*')) {
            return false;
        }

        if ($request->user() !== null) {
            return false;
        }

        if ($request->header('DNT') === '1') {
            return false;
        }

        $userAgent = (string) $request->userAgent();

        if ($userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1) {
            return false;
        }

        return true;
    }

    /**
     * Detect the coarse device category from the user-agent string.
     */
    private function detectDevice(string $userAgent): string
    {
        if (preg_match('/ipad|tablet|playbook|silk|(android(?!.*mobile))/i', $userAgent) === 1) {
            return 'tablet';
        }

        if (preg_match('/mobile|iphone|ipod|android|blackberry|opera mini|iemobile|wpdesktop/i', $userAgent) === 1) {
            return 'mobile';
        }

        return 'desktop';
    }

    /**
     * Extract the hostname from the HTTP Referer header when present.
     */
    private function extractReferrerHost(Request $request): ?string
    {
        $referer = $request->headers->get('Referer');

        if (! is_string($referer) || $referer === '') {
            return null;
        }

        $host = parse_url($referer, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return null;
        }

        return strtolower($host);
    }
}
