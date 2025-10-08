<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->hasAnyRole(['above_puc', 'below_puc'])) {
            // Redirect to appropriate dashboard based on user's role
            if (auth()->user()->hasRole('subscriber')) {
                return redirect()->route('subscriber.dashboard');
            }
            if (auth()->user()->hasRole('admin')) {
                return redirect('/admin');
            }
            
            // If no specific role, redirect to subscriber dashboard
            return redirect()->route('subscriber.dashboard');
        }

        return $next($request);
    }
}
