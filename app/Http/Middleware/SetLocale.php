<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        $locale = Session::get('locale');
        if (! $locale) {
            $locale = $request->cookie('locale', config('app.locale'));
        }
        $allowed = ['en','fr'];
        if (! in_array($locale, $allowed, true)) {
            $locale = 'en';
        }
        App::setLocale($locale);
        return $next($request);
    }
}
