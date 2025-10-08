<?php

namespace App\Http\Controllers;

use App\Models\MasterSubscription;
use App\Models\UserSubscription;
use App\Models\UserDetails;
use App\Models\User;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    protected $razorpayService;

    public function __construct(RazorpayService $razorpayService)
    {
        $this->middleware('auth');
        $this->razorpayService = $razorpayService;
    }

    // public function showOptions()
    // {
    //     $user = auth()->user();
        
    //     // Get user's active subscription IDs
    //     $userActiveSubscriptionIds = $user->activeSubscriptions()
    //         ->pluck('subscription_id')
    //         ->toArray();
        
    //     // Also get all user subscriptions for debugging
    //     $allUserSubscriptions = $user->subscriptions()
    //         ->with('subscription')
    //         ->get();
        
    //     // Get all available subscription plans, excluding ones user already has
    //     $subscriptionsQuery = MasterSubscription::where('status', 'Active');
        
    //     // Only exclude if user has active subscriptions
    //     if (!empty($userActiveSubscriptionIds)) {
    //         $subscriptionsQuery->whereNotIn('id', $userActiveSubscriptionIds);
    //     }
        
    //     $subscriptions = $subscriptionsQuery->orderBy('type')
    //         ->orderBy('price')
    //         ->get();

    //     return view('subscription.options', compact('subscriptions'));
    // }

    public function showOptions()
    {
        $user = auth()->user();
        
        // Get user's active subscription types (online/offline)
        $userActiveSubscriptionTypes = $user->activeSubscriptions()
            ->with('subscription')
            ->get()
            ->pluck('subscription.type')
            ->unique()
            ->toArray();
        
        // Debug: Log user's active subscription types
        Log::info('User subscription options', [
            'user_id' => $user->id,
            'active_subscription_types' => $userActiveSubscriptionTypes,
            'total_active_types' => count($userActiveSubscriptionTypes)
        ]);
        
        // Get all available subscription plans, excluding types user already has
        $today = now()->startOfDay();
        $subscriptionsQuery = MasterSubscription::where('status', 'Active')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today);
        
        // Only exclude if user has active subscriptions of that type
        if (!empty($userActiveSubscriptionTypes)) {
            $subscriptionsQuery->whereNotIn('type', $userActiveSubscriptionTypes);
        }
        
        $subscriptions = $subscriptionsQuery->orderBy('type')
            ->orderBy('price')
            ->get();
        
        // Debug: Log available subscriptions
        Log::info('Available subscriptions for user', [
            'user_id' => $user->id,
            'available_subscriptions_count' => $subscriptions->count(),
            'available_subscription_types' => $subscriptions->pluck('type')->unique()->toArray(),
            'available_subscription_ids' => $subscriptions->pluck('id')->toArray()
        ]);

        return view('subscription.options', compact('subscriptions'));
    }


    public function showSubscriptionForm(Request $request)
    {
        // If a type is provided, compute the active plan for that type
        if ($request->filled('type')) {
            $type = $request->get('type');
            $subscription = MasterSubscription::where('type',$type)->where('status','Active')->first();
            if (!$subscription) {
                return redirect()->back()->with('error', 'No active plan available for this type yet.');
            }
        } else {
            $subscriptionId = $request->get('subscription_id');
            $subscription = MasterSubscription::findOrFail($subscriptionId);
            if ($subscription->status !== 'Active') {
                return redirect()->back()->with('error', 'This subscription is not available');
            }
        }

        $userDetails = auth()->user()->userDetails; // fetch existing details

        return view('subscription.form', compact('subscription', 'userDetails'));
    }

    public function processSubscription(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subscription_id' => ['required', 'exists:master_subscriptions,id'],
            'referral_code' => ['nullable', 'string', 'max:255'],
            // Address fields for offline subscriptions
            'house_number' => ['required_if:subscription_type,offline', 'string', 'max:255'],
            'place' => ['required_if:subscription_type,offline', 'string', 'max:255'],
            'road' => ['nullable', 'string', 'max:255'],
            'block' => ['nullable', 'string', 'max:255'],
            'village' => ['required_if:subscription_type,offline', 'string', 'max:255'],
            'taluk' => ['required_if:subscription_type,offline', 'string', 'max:255'],
            'district' => ['required_if:subscription_type,offline', 'string', 'max:255'],
            'state' => ['required_if:subscription_type,offline', 'string', 'max:255'],
            'pincode' => ['required_if:subscription_type,offline', 'numeric'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = auth()->user();
        $subscription = MasterSubscription::findOrFail($request->subscription_id);

        // Validate referral code if provided
        $referredBy = null;
        if ($request->referral_code) {
            $referredBy = User::where('referral_code', $request->referral_code)
                ->where('id', '!=', $user->id) // Cannot refer self
            ->first();

            if (!$referredBy) {
                return redirect()->back()
                    ->withErrors(['referral_code' => 'Invalid referral code or cannot refer yourself'])
                    ->withInput();
            }
        }

        // Save address for offline subscriptions
        if ($subscription->type === 'offline') {
            $userDetails = $user->userDetails ?? new UserDetails();
            $userDetails->user_id = $user->id;
            $userDetails->house_number = $request->house_number;
            $userDetails->place = $request->place;
            $userDetails->road = $request->road;
            $userDetails->block = $request->block;
            $userDetails->village = $request->village;
            $userDetails->taluk = $request->taluk;
            $userDetails->district = $request->district;
            $userDetails->state = $request->state;
            $userDetails->pincode = $request->pincode;
            $userDetails->save();
        }

        // Create user subscription record with pending status
            $userSubscription = UserSubscription::create([
                'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'referred_by_id' => $referredBy?->id,
            'referral_code' => $request->referral_code,
            'refer_type' => $subscription->type,
            'register_type' => $referredBy ? 'referred' : 'self',
            'price' => $subscription->price,
            'start_date' => $subscription->start_date, // Use plan dates
            'end_date' => $subscription->end_date, // Use plan dates
            'razorpay_status' => 'pending',
                'status' => 'inactive',
            ]);

        // Create Razorpay order
        $orderData = [
            'amount' => $subscription->price * 100, // Convert to paise
            'currency' => 'INR',
            'receipt' => 'sub_' . $userSubscription->id . '_' . time(),
        ];

        $razorpayOrder = $this->razorpayService->createOrder($orderData);

        if (!$razorpayOrder) {
            // Delete the subscription record if order creation fails
            $userSubscription->delete();
            return redirect()->back()->with('error', 'Failed to create payment order');
        }

        // Update subscription with transaction ID
        $userSubscription->update([
            'transaction_id' => $razorpayOrder['id'],
            'razorpay_status' => 'created',
        ]);

        // Get fresh data to avoid caching issues
        $freshUser = User::find($user->id);
        $freshSubscription = MasterSubscription::find($subscription->id);

        return view('subscription.payment', [
            'order' => $razorpayOrder,
            'subscription' => $freshSubscription,
            'userSubscription' => $userSubscription,
            'user' => $freshUser, // Pass fresh user data
        ]);
    }

    public function handlePaymentCallback(Request $request)
    {
        
        // Handle failed payments from JavaScript
        if ($request->has('payment_failed') && $request->payment_failed) {
            Log::info('Payment failed callback received', [
                'order_id' => $request->razorpay_order_id,
                'error_code' => $request->error_code ?? 'unknown',
                'error_description' => $request->error_description ?? 'unknown'
            ]);
            
            $userSubscription = UserSubscription::where('transaction_id', $request->razorpay_order_id)->first();
            
            if ($userSubscription) {
                $userSubscription->update([
                    'razorpay_status' => 'failed',
                    'status' => 'inactive',
                ]);
                
                Log::info('User subscription updated to failed', [
                    'subscription_id' => $userSubscription->id,
                    'user_id' => $userSubscription->user_id
                ]);
            } else {
                Log::warning('User subscription not found for failed payment', [
                    'order_id' => $request->razorpay_order_id
                ]);
            }

            return response()->json([
                'success' => false,
                'redirect' => '/dashboard?payment=failed&message=' . urlencode('Payment failed. Please try again.')
            ]);

        }

        // Handle successful payment verification
        $validator = Validator::make($request->all(), [
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect('/dashboard')->with('error', 'Invalid payment data');
        }

        // Find the subscription record
        $userSubscription = UserSubscription::where('transaction_id', $request->razorpay_order_id)->first();
        
        if (!$userSubscription) {
            return redirect('/dashboard')->with('error', 'Subscription not found');
        }

        // Verify payment signature
        $isValid = $this->razorpayService->verifyPaymentSignature([
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_signature' => $request->razorpay_signature,
        ]);

        if ($isValid) {
            // Payment Success
            $userSubscription->update([
                'razorpay_status' => 'success',
                'status' => 'active',
                'subscribed_date' => now(),
            ]);

            $message = $userSubscription->refer_type === 'offline' 
                ? 'Payment successful, you will receive papers from next month.'
                : 'Payment successful, read your papers.';

            return redirect('/dashboard')->with('success', $message);
        } else {
            // Payment Failed
            $userSubscription->update([
                'razorpay_status' => 'failed',
                'status' => 'inactive',
            ]);

            return redirect('/dashboard')->with('error', 'Payment verification failed. Please try again.');
        }
    }
}