<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterSubscription;
use App\Models\UserSubscription;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        $today = now()->startOfDay();

        // Get user's active subscriptions (within valid date range)
        $activeSubscriptions = $user->activeSubscriptions()->with('subscription')->get();
        $activeSubscriptionIds = $activeSubscriptions->pluck('subscription_id')->toArray();

        //Get all active master plans (must use ->get(), not ->exists())
        $activeMasterPlans = MasterSubscription::where('status', 'Active')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->get(); // <-- important

        //Now this works because it's a collection
        $hasActivePlans = $activeMasterPlans->isNotEmpty();

        // Check if user should see the "subscribe" button (no active subscriptions)
        $showSubscribeButton = $activeSubscriptions->isEmpty();

        //Check if there are NEW plans that user hasn't purchased
        $hasNewPlans = $activeMasterPlans
            ->whereNotIn('id', $activeSubscriptionIds)
            ->isNotEmpty();

        // Other logic
        $userDetails = $user->userDetails;
        $userRole = $user->roles->first()?->name ?? 'No Role';
        $isStudent = $user->hasAnyRole(['above_puc', 'below_puc']);
        $isSubscriber = $user->activeSubscriptions()->exists();
        $canUpload = $isStudent || $isSubscriber;

        return view('dashboard.index', compact(
            'activeSubscriptions',
            'activeMasterPlans',
            'showSubscribeButton',
            'hasActivePlans',
            'hasNewPlans',
            'userDetails',
            'userRole',
            'user',
            'canUpload',
            'isStudent',
            'isSubscriber'
        ));
    }


    public function index__org()
    {
        $user = auth()->user();
        
        // Get user's active subscriptions
        $activeSubscriptions = $user->activeSubscriptions()->with('subscription.papers')->get();
        
        // Only show current active plan per type (within date range)
        $today = now()->startOfDay();
        $online = MasterSubscription::where('type','online')
            ->where('status','Active')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->first();
        $offline = MasterSubscription::where('type','offline')
            ->where('status','Active')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->first();
        $availablePlans = collect([$online, $offline])->filter();
        
        // Check if there are any plans available at all (within date range)
        $hasActivePlans = MasterSubscription::where('status', 'Active')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->exists();
        
        // Check if user should see subscribe button (no active subscriptions)
        $showSubscribeButton = $activeSubscriptions->isEmpty();
        
        // Get user details if they exist
        $userDetails = $user->userDetails;
        
        // Get user's role
        $userRole = $user->roles->first()?->name ?? 'No Role';

        // Upload eligibility (students OR active subscribers can upload)
        $isStudent = $user->hasAnyRole(['above_puc', 'below_puc']);
        $isSubscriber = $user->activeSubscriptions()->exists();
        $canUpload = $isStudent || $isSubscriber;
        
        return view('dashboard.index', compact(
            'activeSubscriptions', 
            'availablePlans', 
            'showSubscribeButton',
            'hasActivePlans',
            'userDetails',
            'userRole',
            'user',
            'canUpload',
            'isStudent',
            'isSubscriber'
        ));
    }
}
