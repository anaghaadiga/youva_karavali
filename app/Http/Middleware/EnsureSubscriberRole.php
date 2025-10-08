<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriberRole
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

        if (!auth()->user()->hasRole('subscriber')) {
            // Redirect to appropriate dashboard based on user's role
            if (auth()->user()->hasAnyRole(['above_puc', 'below_puc'])) {
                return redirect()->route('student.dashboard');
            }
            if (auth()->user()->hasRole('admin')) {
                return redirect('/admin');
            }
            
            // If no specific role, redirect to student dashboard
            return redirect()->route('student.dashboard');
        }

        return $next($request);
    }
}
