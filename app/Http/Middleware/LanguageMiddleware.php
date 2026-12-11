<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class LanguageMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = config('app.available_locales', [
            'ar',
            'en',
            'fr',
            'de',
        ]);

        $locale = Session::get('locale', config('app.locale', 'ar'));

        if (!in_array($locale, $availableLocales, true)) {
            $locale = config('app.locale', 'ar');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
