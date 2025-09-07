<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = ['en', 'sr'];
        $locale = 'en'; // Default locale
        
        // Check if user has a language preference in cookie
        if ($request->hasCookie('locale')) {
            $cookieLocale = $request->cookie('locale');
            if (in_array($cookieLocale, $availableLocales)) {
                $locale = $cookieLocale;
            }
        }
        // Check if user is changing language via URL
        elseif ($request->has('locale')) {
            $requestedLocale = $request->get('locale');
            if (in_array($requestedLocale, $availableLocales)) {
                $locale = $requestedLocale;
            }
        }
        // Try to detect from browser Accept-Language header
        elseif ($request->hasHeader('Accept-Language')) {
            $browserLang = substr($request->header('Accept-Language'), 0, 2);
            if (in_array($browserLang, $availableLocales)) {
                $locale = $browserLang;
            }
        }
        
        // Set the application locale
        App::setLocale($locale);
        
        $response = $next($request);
        
        // If locale was changed via URL parameter, set cookie
        if ($request->has('locale') && in_array($request->get('locale'), $availableLocales)) {
            $response->withCookie(Cookie::make('locale', $request->get('locale'), 60 * 24 * 365)); // 1 year
        }
        
        return $response;
    }
}