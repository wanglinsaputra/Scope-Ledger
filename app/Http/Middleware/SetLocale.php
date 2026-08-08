<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    private const SUPPORTED = ['en', 'id'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        // User preference wins when authenticated.
        if ($request->user()?->locale) {
            $locale = $this->baseLocale($request->user()->locale);
        }

        // Otherwise detect from Accept-Language.
        if (! $locale) {
            $locale = $this->detect($request->getPreferredLanguage() ?? 'en');
        }

        App::setLocale($locale);

        return $next($request);
    }

    private function detect(string $language): string
    {
        $base = $this->baseLocale($language);

        return in_array($base, self::SUPPORTED, true) ? $base : 'en';
    }

    private function baseLocale(string $locale): string
    {
        return strtolower(explode('-', explode('_', $locale)[0])[0]);
    }
}