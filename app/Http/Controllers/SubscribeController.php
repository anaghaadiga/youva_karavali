<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MasterSubscription;
use App\Models\UserSubscription;
use App\Models\ReferralHistory;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SubscribeController extends Controller
{
    public function __construct()
    {
        //
    }
    public function showForm()
    {
        // Fetch current active plan for online type
        $currentSubscription = MasterSubscription::where('type','online')->where('status','Active')->first();

        if (!$currentSubscription) {
            // Check if there are any subscriptions at all
            $totalSubscriptions = MasterSubscription::count();
            
            if ($totalSubscriptions === 0) {
                return view('auth.subscribe', [
                    'error' => 'No subscriptions have been created yet. Please contact the administrator.',
                    'currentSubscription' => null
                ]);
            } else {
                return view('auth.subscribe', [
                    'error' => 'No active subscription is currently available. Please contact support.',
                    'currentSubscription' => null
                ]);
            }
        }

        return view('auth.subscribe', compact('currentSubscription'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
            'referral_code' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Fetch current active plan for online type
            $subscription = MasterSubscription::where('type','online')->where('status','Active')->first();

            if (!$subscription) {
                throw new \Exception('No active subscription is currently available.');
            }

            // Create user
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'status'   => 'active',
            ]);

            // Assign subscriber role
            $user->assignRole('subscriber');

            // Validate referral code if provided
            $referrer = null;
            if ($request->filled('referral_code')) {
                $referrer = User::where('referral_code', $request->referral_code)->first();
                if (!$referrer) {
                    throw new \Exception('Invalid referral code.');
                }
            }

            // Create Razorpay order
            $razorpayService = new RazorpayService();
            $receipt = 'receipt_' . $user->id . '_' . time();
            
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

            // Login the user
            Auth::login($user);

            // Return payment page with Razorpay order details
            return view('payment.razorpay', [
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
                return redirect()->route('subscribe.form')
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

            return redirect()->route('subscriber.dashboard')
                ->with('success', 'Payment successful! Welcome to our service.');

        } catch (\Exception $e) {
            return redirect()->route('subscribe.form')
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

        return redirect()->route('subscribe.form')
            ->with('error', 'Payment failed. Please try again.');
    }
}
