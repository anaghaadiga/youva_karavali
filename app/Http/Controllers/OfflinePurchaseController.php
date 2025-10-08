<?php

namespace App\Http\Controllers;

use App\Models\MasterSubscription;
use App\Models\OfflineSubscriber;
use App\Models\ReferralHistory;
use App\Models\User;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OfflinePurchaseController extends Controller
{
    public function form()
    {
        $plan = MasterSubscription::where('status', 'Active')
            ->where('type', 'offline')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->first();

        return view('subscriber.offline_buy', compact('plan'));
    }

    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'referral_code' => 'nullable|string|max:255',
        ]);

        $subscription = MasterSubscription::where('status', 'Active')
            ->where('type', 'offline')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->firstOrFail();

        // Validate referral code if provided
        $referrer = null;
        if (!empty($validated['referral_code'])) {
            $referrer = User::where('referral_code', $validated['referral_code'])->first();
            if (!$referrer) {
                return back()->withInput()->withErrors(['referral_code' => 'Invalid referral code.']);
            }
        }

        return DB::transaction(function () use ($validated, $subscription, $referrer) {
            $offline = OfflineSubscriber::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? null,
                'master_sub_id' => $subscription->id,
                'referral_code' => $validated['referral_code'] ?? null,
                'payment_status' => 'pending',
            ]);

            $razorpay = new RazorpayService();
            $orderResult = $razorpay->createOrder($subscription->price, 'INR', 'offline_'.$offline->id.'_'.time());
            if (!$orderResult['success']) {
                abort(422, 'Failed to create payment order.');
            }

            $offline->update(['transaction_id' => $orderResult['order']['id']]);

            return view('payment.razorpay_offline', [
                'order' => $orderResult['order'],
                'subscription' => $subscription,
                'offline' => $offline,
                'referrer' => $referrer,
            ]);
        });
    }

    public function paymentSuccess(Request $request)
    {
        $data = $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $razorpay = new RazorpayService();
        $verification = $razorpay->verifyPayment($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature']);
        if (!$verification['success']) {
            return redirect()->route('offline.buy')->with('error', 'Payment verification failed.');
        }

        $offline = OfflineSubscriber::where('transaction_id', $data['razorpay_order_id'])->firstOrFail();

        DB::transaction(function () use ($offline, $data) {
            $offline->update([
                'payment_status' => 'paid',
                'paid_date' => now(),
            ]);

            if ($offline->referral_code) {
                $referrer = User::where('referral_code', $offline->referral_code)->first();
                if ($referrer) {
                    ReferralHistory::create([
                        'offline_subscriber_id' => $offline->id,
                        'referred_by_id' => $referrer->id,
                        'code' => $offline->referral_code,
                        'referred_date' => now(),
                        'payment_status' => 'paid',
                        'refer_type' => 'physical',
                    ]);
                }
            }
        });

        return redirect()->route('offline.buy')->with('success', 'Payment successful! You will receive your paper soon.');
    }
}


