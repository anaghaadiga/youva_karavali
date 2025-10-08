<?php

namespace App\Http\Controllers;

use App\Models\MasterSubscription;
use App\Models\UserSubscription;
use App\Models\ReferralHistory;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentSubscriptionController extends Controller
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

    public function showForm()
    {
        $user = Auth::user();
        
        // Check if student already has active subscription
        $activeSubscriptions = $user->activeSubscriptions()->get();
        if (!$activeSubscriptions->isEmpty()) {
            return redirect()->route('student.dashboard')
                ->with('info', 'You already have an active subscription.');
        }

        // Get the current active online subscription
        $currentSubscription = MasterSubscription::where('status', 'Active')
            ->where('type', 'online')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if (!$currentSubscription) {
            return view('student.subscribe', [
                'error' => 'No active subscription is currently available. Please contact support.',
                'currentSubscription' => null
            ]);
        }

        return view('student.subscribe', compact('currentSubscription'));
    }

    public function subscribe(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'referral_code' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Get the current active subscription
            $subscription = MasterSubscription::where('status', 'Active')
                ->where('type', 'online')
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->first();

            if (!$subscription) {
                throw new \Exception('No active subscription is currently available.');
            }

            // Validate referral code if provided
            $referrer = null;
            if ($request->filled('referral_code')) {
                $referrer = \App\Models\User::where('referral_code', $request->referral_code)->first();
                if (!$referrer) {
                    return back()->withInput()->withErrors(['referral_code' => 'Invalid referral code.']);
                }
            }

            // Create Razorpay order
            $razorpayService = new RazorpayService();
            $receipt = 'student_' . $user->id . '_' . time();
            
            $orderResult = $razorpayService->createOrder(
                $subscription->price,
                'INR',
                $receipt
            );

            if (!$orderResult['success']) {
                throw new \Exception('Failed to create payment order: ' . $orderResult['error']);
            }

            // Create user subscription record
            $userSubscription = UserSubscription::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'subscribed_date' => now(),
                'start_date' => $subscription->start_date,
                'end_date' => $subscription->end_date,
                'price' => $subscription->price,
                'transaction_id' => $orderResult['order']['id'],
                'razorpay_status' => 'created',
                'status' => 'inactive', // Will be activated after payment
            ]);

            // Create referral history (pending) for online if referral code was used
            if ($referrer) {
                ReferralHistory::create([
                    'user_id' => $user->id,
                    'offline_subscriber_id' => null,
                    'referred_by_id' => $referrer->id,
                    'code' => $request->referral_code,
                    'referred_date' => now(),
                    'payment_status' => 'pending',
                    'refer_type' => 'online',
                ]);
            }

            DB::commit();

            // Return payment page with Razorpay order details
            return view('payment.razorpay_student', [
                'order' => $orderResult['order'],
                'user' => $user,
                'subscription' => $subscription,
                'userSubscription' => $userSubscription
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function paymentSuccess(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        try {
            $razorpayService = new RazorpayService();
            
            // Verify payment
            $verification = $razorpayService->verifyPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature
            );

            if (!$verification['success']) {
                return redirect()->route('student.subscribe')
                    ->with('error', 'Payment verification failed. Please try again.');
            }

            // Update user subscription
            $userSubscription = UserSubscription::where('transaction_id', $request->razorpay_order_id)
                ->firstOrFail();

            $userSubscription->update([
                'razorpay_status' => 'success',
                'status' => 'active',
            ]);

            // Mark referral history paid for this user if exists
            ReferralHistory::where('user_id', $userSubscription->user_id)
                ->where('payment_status', 'pending')
                ->where('refer_type', 'online')
                ->update(['payment_status' => 'paid']);

            return redirect()->route('student.dashboard')
                ->with('success', 'Payment successful! You now have access to all subscription papers.');

        } catch (\Exception $e) {
            return redirect()->route('student.subscribe')
                ->with('error', 'Payment processing failed. Please try again.');
        }
    }

    public function paymentFailed(Request $request)
    {
        // Update subscription status to failed
        if ($request->has('razorpay_order_id')) {
            UserSubscription::where('transaction_id', $request->razorpay_order_id)
                ->update(['razorpay_status' => 'failed']);
        }

        return redirect()->route('student.subscribe')
            ->with('error', 'Payment failed. Please try again.');
    }
}
