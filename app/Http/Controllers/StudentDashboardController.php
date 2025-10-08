<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->hasAnyRole(['above_puc', 'below_puc'])) {
                abort(403, 'Access denied. Students only.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get active subscriptions for the user
        $activeSubscriptions = $user->activeSubscriptions()
            ->with(['subscription.papers' => function($query) {
                $query->orderBy('year', 'desc')
                      ->orderBy('month', 'desc');
            }])
            ->get();

        // Plans data for dashboard (mirror /subscribe conditions)
        $today = now()->startOfDay();
        $pendingSubscriptions = $user->subscriptions()
            ->with('subscription')
            ->where('razorpay_status', 'success')
            ->whereDate('start_date', '>', $today)
            ->orderBy('start_date')
            ->get();

        $purchasedIds = $user->subscriptions()
            ->where('razorpay_status', 'success')
            ->pluck('subscription_id');

        $availablePlans = \App\Models\MasterSubscription::where('status', 'Active')
            ->where('type', 'online')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->whereNotIn('id', $purchasedIds)
            ->orderBy('start_date')
            ->get();

        // If no active subscriptions, show subscription option
        if ($activeSubscriptions->isEmpty()) {
            return view('student.dashboard', [
                'activeSubscriptions' => collect(),
                'showSubscribeButton' => true,
                'pendingSubscriptions' => $pendingSubscriptions,
                'availablePlans' => $availablePlans,
            ]);
        }

        return view('student.dashboard', [
            'activeSubscriptions' => $activeSubscriptions,
            'showSubscribeButton' => false,
            'pendingSubscriptions' => $pendingSubscriptions,
            'availablePlans' => $availablePlans,
        ]);
    }

    public function viewPaper($paperId)
    {
        // Redirect to the new papers system
        return redirect()->route('papers.show', $paperId);
    }

    public function servePdf($paperId)
    {
        // Redirect to the new papers system
        return redirect()->route('papers.serve', $paperId);
    }
}
