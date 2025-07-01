<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectAdminUsers
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is authenticated and is an admin, redirect to admin panel
        if (Auth::check() && Auth::user()->isAdmin()) {
            // Use proper external redirect for Inertia
            if ($request->inertia()) {
                return response('', 409, ['X-Inertia-Location' => '/admin']);
            }
            return redirect('/admin');
        }

        return $next($request);
    }
}
