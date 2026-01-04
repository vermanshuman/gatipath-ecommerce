<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     * 
     * Reads language from session or cookie, defaults to English,
     * and applies locale to every request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Read language from cookie first (persists across login/logout), then session, default to English
        $locale = Cookie::get('locale') ?? Session::get('locale') ?? 'en';
        
        // Validate locale (only allow 'en' or 'bn')
        if (!in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }
        
        // Apply locale to current request
        App::setLocale($locale);
        
        // Ensure locale is in session for current request
        if (!Session::has('locale')) {
            Session::put('locale', $locale);
        }
        
        return $next($request);
    }
}
