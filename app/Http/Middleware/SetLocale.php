<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Str;

class SetLocale
{
    public function handle($request, Closure $next)
    {
      
        $available = config('app.available_locales', ['en']);
        $sessionLocale = $request->session()->get('locale');
        $cookieLocale  = $request->cookie('locale');
        $userLocale    = optional($request->user())->locale;
        $queryLocale   = $request->query('lang');

        $headerLocale = $request->getPreferredLanguage($available);

        // Priority: user -> query -> session -> cookie -> header -> app default
        $locale = $userLocale
            ?? (in_array($queryLocale, $available) ? $queryLocale : null)
            ?? $sessionLocale
            ?? (in_array($cookieLocale, $available) ? $cookieLocale : null)
            ?? $headerLocale
            ?? config('app.locale');
   

        app()->setLocale($locale);
        $request->session()->put('locale', $locale);
        // persist for 1 year
        cookie()->queue(cookie('locale', $locale, 60 * 24 * 365));

        return $next($request);
    }
}
