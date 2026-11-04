<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

/**
 * 301-redirect duplicate URL variants (anprix.com, /index.php/seo, /index, /seo/, /seo.php)
 * straight to the clean canonical URL in a single hop, so search engines only
 * ever see one version of a page.
 */
class RedirectToCanonicalUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        $canonical = rtrim(config('anprix.url'), '/');
        $canonicalHost = parse_url($canonical, PHP_URL_HOST);

        $uri = $request->getRequestUri();
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $query = parse_url($uri, PHP_URL_QUERY);

        $clean = preg_replace('#^(/public)?/index(\.php)?(?=/|$)#i', '', $path);
        $clean = '/' . trim(preg_replace('#/{2,}#', '/', $clean), '/');

        // Old static-site URLs like /seo.php -> /seo, but only when that page exists.
        if (preg_match('#^(.+)\.php$#i', $clean, $m) && $this->routeExists($m[1])) {
            $clean = $m[1];
        }

        // Only fold the bare domain into www (or vice versa); leave other hosts
        // such as lv.anprix.com or localhost alone.
        $host = strtolower($request->getHost());
        $wrongHost = $canonicalHost
            && $host !== $canonicalHost
            && preg_replace('/^www\./', '', $host) === preg_replace('/^www\./', '', $canonicalHost);

        if ($clean === $path && ! $wrongHost) {
            return $next($request);
        }

        return redirect()->to($canonical . $clean . ($query ? '?' . $query : ''), 301);
    }

    private function routeExists(string $path): bool
    {
        try {
            Route::getRoutes()->match(Request::create($path));

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
