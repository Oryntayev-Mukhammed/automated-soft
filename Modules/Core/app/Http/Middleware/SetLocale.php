<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Force locale to be one of the supported values.
     * Redirects GET/HEAD requests without locale prefix to the default locale.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('core.locales', ['en', 'de']);
        $default = config('core.default_locale', 'en');

        $locale = $request->route('locale') ?? $request->segment(1);

        if (! $locale || ! in_array($locale, $supported, true)) {
            $locale = $default;

            if ($this->shouldRedirect($request)) {
                $normalizedPath = $this->stripLeadingLocale($request->path(), $supported);
                $targetPath = trim($locale.'/'.ltrim($normalizedPath, '/'), '/');
                $query = $request->getQueryString();

                return redirect('/'.$targetPath.($query ? '?'.$query : ''));
            }
        }

        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        return $next($request);
    }

    private function stripLeadingLocale(string $path, array $supported): string
    {
        $segments = explode('/', ltrim($path, '/'));

        if (isset($segments[0]) && in_array($segments[0], $supported, true)) {
            array_shift($segments);
        }

        return implode('/', $segments);
    }

    private function shouldRedirect(Request $request): bool
    {
        if ($request->expectsJson()) {
            return false;
        }

        return in_array($request->getMethod(), ['GET', 'HEAD'], true);
    }
}
