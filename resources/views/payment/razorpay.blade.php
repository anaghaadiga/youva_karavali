@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                    <h4 class="mb-0"><i class="fa fa-credit-card mr-2"></i>Complete Payment</h4>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h5>{{ $subscription->name }}</h5>
                        <p class="text-muted mb-1">Amount: ₹{{ number_format($subscription->price, 2) }}</p>
                        <p class="text-muted">Valid: {{ $subscription->start_date->format('M d, Y') }} - {{ $subscription->end_date->format('M d, Y') }}</p>
                    </div>

                    <div class="alert alert-info">
                        <i class="fa fa-info-circle mr-2 mt-1"></i>
                        You will be redirected to Razorpay for secure payment processing.
                    </div>

                    <form id="payment-form" action="{{ route('payment.success') }}" method="POST">
                        @csrf
                        <input type="hidden" name="razorpay_order_id" value="{{ $order['id'] }}">
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                        
                        <button type="button" id="pay-button" class="btn btn-style btn-primary w-100" style="font-size:18px; padding:14px 18px;">
                            <i class="fa fa-lock mr-2"></i>Pay ₹{{ number_format($subscription->price, 2) }}<span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('subscribe.form') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fa fa-arrow-left mr-1"></i>Back to Subscription
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const payButton = document.getElementById('pay-button');
    const paymentForm = document.getElementById('payment-form');
    
    payButton.addEventListener('click', function() {
        const options = {
            "key": "{{ config('services.razorpay.key') }}",
            "amount": "{{ $order['amount'] }}",
            "currency": "{{ $order['currency'] }}",
            "name": "{{ config('app.name') }}",
            "description": "{{ $subscription->name }} Subscription",
            "image": "{{ asset('yk-logo.jpg') }}",
            "order_id": "{{ $order['id'] }}",
            "handler": function (response) {
                // Set the payment details in the form
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                document.getElementById('razorpay_signature').value = response.razorpay_signature;
                
                // Submit the form
                paymentForm.submit();
            },
            "prefill": {
                "name": "{{ $user->name }}",
                "email": "{{ $user->email }}",
                "contact": "{{ $user->phone }}"
            },
            "notes": {
                "address": "News Portal Subscription",
                "merchant_order_id": "{{ $order['id'] }}"
            },
            "theme": {
                "color": "#007bff"
            },
            "modal": {
                "ondismiss": function() {
                    // Redirect to failed payment page
                    window.location.href = "{{ route('payment.failed', ['razorpay_order_id' => $order['id']]) }}";
                }
            }
        };
        
        const rzp = new Razorpay(options);
        rzp.open();
    });
});
</script>
@endsection
