<?php

namespace App\Services;

use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class RazorpayService
{
    protected $api;

    public function __construct()
    {
        $this->api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    public function createOrder($orderData)
    {
        try {
            $order = $this->api->order->create($orderData);
            
            return $order;
        } catch (\Exception $e) {
            Log::error('Razorpay order creation failed: ' . $e->getMessage());
            
            return null;
        }
    }

    public function verifyPaymentSignature($attributes)
    {
        try {
            $this->api->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (\Exception $e) {
            Log::error('Razorpay payment verification failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getPaymentDetails($paymentId)
    {
        try {
            $payment = $this->api->payment->fetch($paymentId);
            
            return [
                'success' => true,
                'payment' => $payment
            ];
        } catch (\Exception $e) {
            Log::error('Razorpay payment fetch failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verify Razorpay webhook signature.
     *
     * @param string $payload Raw request body
     * @param string|null $providedSignature Signature from header 'X-Razorpay-Signature'
     * @return bool
     */
    public function verifyWebhookSignature(string $payload, ?string $providedSignature): bool
    {
        try {
            if (!$providedSignature) {
                Log::warning('Razorpay webhook missing signature header');
                return false;
            }

            $secret = config('services.razorpay.webhook_secret');
            if (!$secret) {
                Log::error('Razorpay webhook secret not configured');
                return false;
            }

            $expectedSignature = hash_hmac('sha256', $payload, $secret);
            $isValid = hash_equals($expectedSignature, $providedSignature);

            if (!$isValid) {
                Log::warning('Razorpay webhook signature verification failed');
            }

            return $isValid;
        } catch (\Throwable $e) {
            Log::error('Razorpay webhook verification error: ' . $e->getMessage());
            return false;
        }
    }
}
