<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionPaper;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Auth;

class SubscriptionPaperController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display all papers for active online subscribers
     */
    public function index()
    {
        $user = Auth::user();
        
        // Check if user has active online subscription
        $hasActiveOnlineSubscription = $user->activeSubscriptions()
            ->whereHas('subscription', function ($query) {
                $query->where('type', 'online');
            })
            ->exists();

        if (!$hasActiveOnlineSubscription) {
            return redirect('/dashboard')->with('error', 'You need an active online subscription to access papers.');
        }

        // Get all papers from user's active online subscriptions
        $activeSubscriptions = $user->activeSubscriptions()
            ->whereHas('subscription', function ($query) {
                $query->where('type', 'online');
            })
            ->with('subscription.papers')
            ->get();

        // Collect all papers from active subscriptions
        $papers = collect();
        foreach ($activeSubscriptions as $subscription) {
            $papers = $papers->merge($subscription->subscription->papers);
        }

        // Sort papers by year and month (newest first)
        $papers = $papers->sortByDesc(function ($paper) {
            return $paper->year * 100 + $paper->month;
        });

        return view('papers.index', compact('papers', 'activeSubscriptions'));
    }

    /**
     * Display a specific paper
     */
    // public function show($id)
    // {
    //     $user = Auth::user();
        
    //     // Check if user has active online subscription
    //     $hasActiveOnlineSubscription = $user->activeSubscriptions()
    //         ->whereHas('subscription', function ($query) {
    //             $query->where('type', 'online');
    //         })
    //         ->exists();

    //     if (!$hasActiveOnlineSubscription) {
    //         return redirect('/dashboard')->with('error', 'You need an active online subscription to access papers.');
    //     }

    //     $paper = SubscriptionPaper::findOrFail($id);
        
    //     // Verify the paper belongs to user's active subscription
    //     $userHasAccess = $user->activeSubscriptions()
    //         ->whereHas('subscription', function ($query) use ($paper) {
    //             $query->where('id', $paper->subscription_id);
    //         })
    //         ->exists();

    //     if (!$userHasAccess) {
    //         return redirect('/papers')->with('error', 'You do not have access to this paper.');
    //     }
        
    //     return view('papers.show', compact('paper'));
    // }

    public function show($id)
{
    $user = Auth::user();
    
    $paper = SubscriptionPaper::findOrFail($id);
// dd($paper);
    $userHasAccess = $user->activeSubscriptions()
        ->whereHas('subscription', function ($query) use ($paper) {
            $query->where('id', $paper->subscription_id)
                  ->where('type', 'online');
        })->exists();

    if (!$userHasAccess) {
        return redirect('/papers')->with('error', 'You do not have access to this paper.');
    }

    // Generate direct URL for iframe
    $directUrl = route('papers.pdf', $paper->id);

    return view('papers.show', compact('paper', 'directUrl'));
}


    /**
     * Serve PDF file (for iframe embedding)
     */
    public function servePdf($id)
    {
        $user = Auth::user();
        
        // Check if user has active online subscription
        $hasActiveOnlineSubscription = $user->activeSubscriptions()
            ->whereHas('subscription', function ($query) {
                $query->where('type', 'online');
            })
            ->exists();

        if (!$hasActiveOnlineSubscription) {
            abort(403, 'Access denied. Active online subscription required.');
        }

        $paper = SubscriptionPaper::findOrFail($id);
        
        // Verify the paper belongs to user's active subscription
        $userHasAccess = $user->activeSubscriptions()
            ->whereHas('subscription', function ($query) use ($paper) {
                $query->where('id', $paper->subscription_id);
            })
            ->exists();

        if (!$userHasAccess) {
            abort(403, 'Access denied. You do not have access to this paper.');
        }

        // Serve the PDF file
        $filePath = storage_path('app/public/' . $paper->pdf_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'PDF file not found.');
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $paper->month_name . '_' . $paper->year . '.pdf"'
        ]);
    }
}
