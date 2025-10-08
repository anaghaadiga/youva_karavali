<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\UserSubscription;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent(); // raw JSON
        $signature = $request->header('X-Razorpay-Signature');

        // Verify signature
        $expectedSignature = hash_hmac('sha256', $payload, config('services.razorpay.webhook_secret'));
        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Razorpay webhook signature verification failed', [
                'header' => $signature,
                'computed' => $expectedSignature,
            ]);
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $data = json_decode($payload, true);
        $event = $data['event'] ?? 'unknown';
        $paymentEntity = $data['payload']['payment']['entity'] ?? [];
        $orderId = $paymentEntity['order_id'] ?? null;

        Log::info('Razorpay webhook received', ['event' => $event, 'order_id' => $orderId]);

        if ($orderId) {
            $userSubscription = UserSubscription::where('transaction_id', $orderId)->first();

            if ($userSubscription) {
                if ($event === 'payment.failed') {
                    $userSubscription->update([
                        'razorpay_status' => 'failed',
                        'status' => 'inactive',
                    ]);

                    Log::info('Subscription updated to failed via webhook', [
                        'subscription_id' => $userSubscription->id,
                        'user_id' => $userSubscription->user_id,
                        'order_id' => $orderId,
                    ]);
                } elseif ($event === 'payment.captured') {
                    $userSubscription->update([
                        'razorpay_status' => 'success',
                        'status' => 'active',
                        'subscribed_date' => now(),
                    ]);

                    Log::info('Subscription updated to success via webhook', [
                        'subscription_id' => $userSubscription->id,
                        'user_id' => $userSubscription->user_id,
                        'order_id' => $orderId,
                    ]);
                }
            } else {
                Log::warning('No subscription found for webhook order_id', ['order_id' => $orderId]);
            }
        } else {
            Log::warning('Webhook missing order_id', ['payload' => $data]);
        }

        return response()->json(['status' => 'ok']);
    }
}
