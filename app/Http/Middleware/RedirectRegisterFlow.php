<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserSubscription;

class RedirectRegisterFlow
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $user = auth()->user();

            $hasActive = UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->exists();

            if ($hasActive) {
                return redirect()->route('dashboard');
            }

            // No active, send to options/payment page
            return redirect()->route('subscription.options');
        }

        return $next($request);
    }
}


