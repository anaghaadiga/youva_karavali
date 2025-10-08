<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserDetails;
use App\Models\UserSubscription;
use App\Models\MasterSubscription;
use App\Services\RazorpayService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class RegisterOthersController extends Controller
{
    protected $razorpayService;

    public function __construct(RazorpayService $razorpayService)
    {
        $this->razorpayService = $razorpayService;
    }

    public function showForm()
    {
        return view('register_others.form');
    }

    public function processForm(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable','email','max:255'],
            'phone' => ['required','digits:10', 'numeric', 'unique:users,phone'],
            'house_number' => ['required','string','max:255'],
            'place' => ['required','string','max:255'],
            'road' => ['nullable','string','max:255'],
            'block' => ['nullable','string','max:255'],
            'village' => ['required','string','max:255'],
            'taluk' => ['required','string','max:255'],
            'district' => ['required','string','max:255'],
            'state' => ['required','string','max:255'],
            'pincode' => ['required','numeric'],
        ]);

        $registeringUser = auth()->user();

        // Generate random password
        $password = Str::random(8);

        // Create user in pending state
        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($password),
            'status' => 'active', // Pending until payment success
        ]);

        $newUser->assignRole('subscriber');

        // Save user details
        $userDetails = new UserDetails();
        $userDetails->user_id = $newUser->id;
        $userDetails->house_number = $request->house_number;
        $userDetails->place = $request->place;
        $userDetails->road = $request->road;
        $userDetails->block = $request->block;
        $userDetails->village = $request->village;
        $userDetails->taluk = $request->taluk;
        $userDetails->district = $request->district;
        $userDetails->state = $request->state;
        $userDetails->pincode = $request->pincode;
        $userDetails->temp_password = $password; // Store plain password for display
        $userDetails->save();

        // Get all available offline subscription plans
        $offlinePlans = MasterSubscription::where('status','Active')->where('type','offline')->get();
        
        if ($offlinePlans->isEmpty()) {
            // Clean up on failure
            $userDetails->delete();
            $newUser->delete();
            return redirect()->back()->with('error', 'No offline subscription plans available.');
        }

        // Store user data in session for plan selection
        session([
            'register_others_user_id' => $newUser->id,
            'register_others_password' => $password,
            'register_others_referring_user' => $registeringUser->id
        ]);

        // Show plan selection page
        return view('register_others.plan_selection', compact('offlinePlans', 'newUser', 'password'));
    }

    public function processPlanSelection(Request $request)
    {
        $request->validate([
            'plan_id' => ['required', 'exists:master_subscriptions,id']
        ]);

        $userId = session('register_others_user_id');
        $password = session('register_others_password');
        $referringUserId = session('register_others_referring_user');

        if (!$userId || !$password || !$referringUserId) {
            return redirect()->route('register.others.form')->with('error', 'Session expired. Please try again.');
        }

        $newUser = User::find($userId);
        $registeringUser = User::find($referringUserId);
        $offlinePlan = MasterSubscription::find($request->plan_id);

        Log::info('Register others plan selection', [
            'selected_plan_id' => $request->plan_id,
            'plan_name' => $offlinePlan->name ?? 'Not found',
            'plan_price' => $offlinePlan->price ?? 'Not found',
            'user_id' => $userId,
            'referring_user_id' => $referringUserId
        ]);

        if (!$newUser || !$registeringUser || !$offlinePlan) {
            return redirect()->route('register.others.form')->with('error', 'Invalid data. Please try again.');
        }

        // Create pending subscription
        $userSubscription = UserSubscription::create([
            'user_id' => $newUser->id,
            'subscription_id' => $offlinePlan->id,
            'referred_by_id' => $registeringUser->id,
            'referral_code' => $registeringUser->referral_code,
            'register_type' => 'referred',
            'refer_type' => 'offline',
            'price' => $offlinePlan->price,
            'start_date' => $offlinePlan->start_date,
            'end_date' => $offlinePlan->end_date,
            'status' => 'inactive', // Pending until payment success
            'razorpay_status' => 'pending',
            'subscribed_date' => now(),
        ]);

        // Create Razorpay order
        $orderData = [
            'amount' => $offlinePlan->price * 100, // Convert to paise
            'currency' => 'INR',
            'receipt' => 'register_others_' . $userSubscription->id,
            'notes' => [
                'user_id' => $newUser->id,
                'subscription_id' => $userSubscription->id,
                'referred_by' => $registeringUser->id,
                'type' => 'register_others'
            ]
        ];

        try {
            $order = $this->razorpayService->createOrder($orderData);
            
            // Store order ID in subscription
            $userSubscription->update(['transaction_id' => $order['id']]);

            // Clear session data
            session()->forget(['register_others_user_id', 'register_others_password', 'register_others_referring_user']);

            // Redirect to payment page
            return view('register_others.payment', compact('order', 'newUser', 'offlinePlan', 'userSubscription', 'password'));

        } catch (\Exception $e) {
            Log::error('Razorpay order creation failed for register others', [
                'error' => $e->getMessage(),
                'user_id' => $newUser->id,
                'subscription_id' => $userSubscription->id
            ]);

            // Clean up on failure
            $userSubscription->delete();
            $newUser->userDetails->delete();
            $newUser->delete();

            return redirect()->route('register.others.form')->with('error', 'Payment initialization failed. Please try again.');
        }
    }

    public function handlePaymentCallback__test(Request $request)
    {
        Log::info('Register others payment callback received', [
            'method' => $request->method(),
            'all_data' => $request->all(),
            'has_payment_failed' => $request->has('payment_failed'),
            'payment_failed_value' => $request->payment_failed,
            'order_id' => $request->razorpay_order_id,
            'payment_id' => $request->razorpay_payment_id,
        ]);

        if ($request->has('payment_failed') && $request->payment_failed) {
            Log::info('Register others payment failed callback received', [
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

                // Also mark user as failed
                $user = $userSubscription->user;
                $user->update(['status' => 'failed']);

                Log::info('Register others subscription updated to failed', [
                    'subscription_id' => $userSubscription->id,
                    'user_id' => $userSubscription->user_id
                ]);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Payment failed. Please try again.',
                    'redirect' => route('register.others.my-referrals')
                ]);
            }

            //Normal redirect (GET callback)
            return redirect()
                ->route('register.others.my-referrals')
                ->with('error', 'Payment failed. Please try again.');
        }

        // Handle successful payment
        $validator = \Validator::make($request->all(), [
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('register.others.my-referrals')->with('error', 'Invalid payment data');
        }

        $userSubscription = UserSubscription::where('transaction_id', $request->razorpay_order_id)->first();
        
        if (!$userSubscription) {
            return redirect()->route('register.others.my-referrals')->with('error', 'Subscription not found');
        }

        $isValid = $this->razorpayService->verifyPaymentSignature([
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_signature' => $request->razorpay_signature,
        ]);

        if ($isValid) {
            $userSubscription->update([
                'razorpay_status' => 'success',
                'status' => 'active',
            ]);

            // Activate the user
            $user = $userSubscription->user;
            $user->update(['status' => 'active']);

            Log::info('Register others payment successful', [
                'user_id' => $user->id,
                'subscription_id' => $userSubscription->id,
                'payment_id' => $request->razorpay_payment_id
            ]);

            $message = "User '{$user->name}' registered successfully! ";
            return redirect('/dashboard')->with('success', $message);
        } else {
            $userSubscription->update([
                'razorpay_status' => 'failed',
                'status' => 'inactive',
            ]);

            // Mark user as failed
            $user = $userSubscription->user;
            $user->update(['status' => 'inactive']);

            return redirect()->route('register.others.my-referrals')->with('error', 'Payment verification failed. Please try again.');
        }
    }

    public function handlePaymentCallback(Request $request)
{
    Log::info('Register others payment callback received', [
        'method' => $request->method(),
        'all_data' => $request->all(),
        'has_payment_failed' => $request->has('payment_failed'),
        'payment_failed_value' => $request->payment_failed,
        'order_id' => $request->razorpay_order_id,
        'payment_id' => $request->razorpay_payment_id,
    ]);

    // 🚨 Handle Failed Payment
    if ($request->has('payment_failed') && $request->payment_failed) {
        Log::info('Register others payment failed callback received', [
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

            $user = $userSubscription->user;
            $user->update(['status' => 'failed']);

            Log::info('Register others subscription updated to failed', [
                'subscription_id' => $userSubscription->id,
                'user_id' => $userSubscription->user_id
            ]);
        }

        // ✅ If the request came via JS fetch (expects JSON)
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment failed. Please try again.',
                'redirect' => route('register.others.my-referrals')
            ]);
        }

        // ✅ Normal redirect (GET callback)
        return redirect()
            ->route('register.others.my-referrals')
            ->with('error', 'Payment failed. Please try again.');
    }

    // ✅ Handle Successful Payment
    $validator = \Validator::make($request->all(), [
        'razorpay_payment_id' => ['required', 'string'],
        'razorpay_order_id' => ['required', 'string'],
        'razorpay_signature' => ['required', 'string'],
    ]);

    if ($validator->fails()) {
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid payment data.',
                'redirect' => route('register.others.my-referrals')
            ]);
        }
        return redirect()->route('register.others.my-referrals')->with('error', 'Invalid payment data');
    }

    $userSubscription = UserSubscription::where('transaction_id', $request->razorpay_order_id)->first();
    
    if (!$userSubscription) {
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Subscription not found.',
                'redirect' => route('register.others.my-referrals')
            ]);
        }
        return redirect()->route('register.others.my-referrals')->with('error', 'Subscription not found');
    }

    $isValid = $this->razorpayService->verifyPaymentSignature([
        'razorpay_payment_id' => $request->razorpay_payment_id,
        'razorpay_order_id' => $request->razorpay_order_id,
        'razorpay_signature' => $request->razorpay_signature,
    ]);

    if ($isValid) {
        $userSubscription->update([
            'razorpay_status' => 'success',
            'status' => 'active',
        ]);

        $user = $userSubscription->user;
        $user->update(['status' => 'active']);

        Log::info('Register others payment successful', [
            'user_id' => $user->id,
            'subscription_id' => $userSubscription->id,
            'payment_id' => $request->razorpay_payment_id
        ]);

        $message = "User '{$user->name}' registered successfully!";

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $message,
                'redirect' => url('/dashboard')
            ]);
        }

        return redirect('/dashboard')->with('success', $message);
    } else {
        $userSubscription->update([
            'razorpay_status' => 'failed',
            'status' => 'inactive',
        ]);

        $user = $userSubscription->user;
        $user->update(['status' => 'inactive']);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment verification failed. Please try again.',
                'redirect' => route('register.others.my-referrals')
            ]);
        }

        return redirect()->route('register.others.my-referrals')
            ->with('error', 'Payment verification failed. Please try again.');
    }
}


    public function retryPayment($subscriptionId)
    {
        $user = auth()->user();
        
        Log::info('Retry payment attempt', [
            'subscription_id' => $subscriptionId,
            'user_id' => $user->id
        ]);
        
        $userSubscription = UserSubscription::where('id', $subscriptionId)
            ->where('referred_by_id', $user->id)
            ->whereIn('status', ['inactive', 'failed'])
            ->whereIn('razorpay_status', ['failed', 'pending'])
            ->with(['user', 'subscription'])
            ->first();

        if (!$userSubscription) {
            Log::warning('Retry payment - subscription not found', [
                'subscription_id' => $subscriptionId,
                'user_id' => $user->id,
                'subscription_exists' => UserSubscription::where('id', $subscriptionId)->exists(),
                'subscription_status' => UserSubscription::where('id', $subscriptionId)->value('status'),
                'subscription_razorpay_status' => UserSubscription::where('id', $subscriptionId)->value('razorpay_status')
            ]);
            return redirect()->route('register.others.my-referrals')->with('error', 'Subscription not found or not eligible for retry.');
        }

        $newUser = $userSubscription->user;
        $offlinePlan = $userSubscription->subscription;
        $password = $newUser->userDetails->temp_password ?? 'N/A';
        
        Log::info('Retry payment - subscription found', [
            'subscription_id' => $userSubscription->id,
            'user_name' => $newUser->name,
            'plan_name' => $offlinePlan->name,
            'plan_price' => $offlinePlan->price
        ]);

        // Create new Razorpay order
        $orderData = [
            'amount' => $offlinePlan->price * 100, // Convert to paise
            'currency' => 'INR',
            'receipt' => 'register_others_retry_' . $userSubscription->id,
            'notes' => [
                'user_id' => $newUser->id,
                'subscription_id' => $userSubscription->id,
                'referred_by' => $user->id,
                'type' => 'register_others_retry'
            ]
        ];

        try {
            Log::info('Creating Razorpay order for retry payment', [
                'order_data' => $orderData,
                'subscription_id' => $userSubscription->id
            ]);
            
            $order = $this->razorpayService->createOrder($orderData);
            
            Log::info('Razorpay order created successfully', [
                'order_id' => $order['id'],
                'subscription_id' => $userSubscription->id
            ]);
            
            // Update subscription with new order ID
            $userSubscription->update([
                'transaction_id' => $order['id'],
                'razorpay_status' => 'pending',
                'status' => 'inactive'
            ]);

            Log::info('Redirecting to payment page for retry', [
                'order_id' => $order['id'],
                'user_name' => $newUser->name,
                'plan_name' => $offlinePlan->name
            ]);

            // Redirect to payment page
            return view('register_others.payment', compact('order', 'newUser', 'offlinePlan', 'userSubscription', 'password'));

        } catch (\Exception $e) {
            Log::error('Razorpay order creation failed for retry payment', [
                'error' => $e->getMessage(),
                'subscription_id' => $userSubscription->id,
                'order_data' => $orderData
            ]);

            return redirect()->route('register.others.my-referrals')->with('error', 'Payment initialization failed. Please try again.');
        }
    }

    public function myReferrals()
    {
        $user = auth()->user();
        $referrals = UserSubscription::where('referred_by_id', $user->id)
            ->with(['user', 'subscription'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('register_others.my_referrals', compact('referrals'));
    }
}
