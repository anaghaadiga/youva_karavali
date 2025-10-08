<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubscriberDashboardController extends Controller
{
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

        // Compute available plans similar to /subscribe to show a banner
        $today = now()->startOfDay();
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

        // If no active subscriptions, redirect with message
        if ($activeSubscriptions->isEmpty()) {
            return redirect()->route('subscribe.form')
                ->with('info', 'You need to subscribe to access our content.');
        }

        // Debug: Log what papers are being loaded
        \Log::info('Dashboard Papers Debug', [
            'user_id' => $user->id,
            'active_subscriptions' => $activeSubscriptions->toArray(),
            'papers_count' => $activeSubscriptions->sum(function($subscription) {
                return $subscription->subscription->papers->count();
            })
        ]);

        return view('dashboard.subscriber', [
            'activeSubscriptions' => $activeSubscriptions,
            'availablePlans' => $availablePlans,
        ]);
    }

    public function viewPaper($paperId)
{
    $user = Auth::user();
    $activeSubscriptions = $user->activeSubscriptions()->pluck('subscription_id');

    if ($activeSubscriptions->isEmpty()) {
        return redirect()->route('subscriber.dashboard')
            ->with('error', 'You do not have an active subscription.');
    }

    $paper = \App\Models\SubscriptionPaper::whereIn('subscription_id', $activeSubscriptions)
        ->find($paperId);

    if (!$paper) {
        return redirect()->route('subscriber.dashboard')
            ->with('error', 'The requested paper does not exist.');
    }

    $directUrl = route('subscriber.pdf.direct', $paper->id);

    return view('subscriber.pdf-viewer', compact('paper', 'directUrl'));
}


    public function servePdf($paperId)
    {
        $user = Auth::user();
        
        // Check if user has active subscription
        $activeSubscriptions = $user->activeSubscriptions()->pluck('subscription_id');
        
        \Log::info('Serve PDF Debug', [
            'paper_id' => $paperId,
            'user_id' => $user->id,
            'active_subscriptions' => $activeSubscriptions->toArray()
        ]);
        
        if ($activeSubscriptions->isEmpty()) {
            abort(403, 'You do not have an active subscription.');
        }

        // Find the paper and verify it belongs to user's subscription
        $paper = \App\Models\SubscriptionPaper::whereIn('subscription_id', $activeSubscriptions)
            ->findOrFail($paperId);

        \Log::info('Paper Found', [
            'paper_id' => $paper->id,
            'pdf_path' => $paper->pdf_path,
            'file_exists' => Storage::exists($paper->pdf_path),
            'storage_path' => Storage::path($paper->pdf_path)
        ]);

        if (!Storage::disk('public')->exists($paper->pdf_path)) {
            abort(404, 'File not found: ' . $paper->pdf_path);
        }
        
        return response()->file(
            Storage::disk('public')->path($paper->pdf_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $paper->month_name . '_' . $paper->year . '.pdf"',
                'Cache-Control' => 'no-cache, must-revalidate',
            ]
        );
        
    }
}
