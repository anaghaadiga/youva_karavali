@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-4" style="background: linear-gradient(120deg,#10b981,#059669); color: #fff;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-credit-card" style="font-size: 1.25rem;margin-right:0.3rem;"></i>
                            <h4 class="mb-0">Payment for {{ $subscription->name }}</h4>
                        </div>
                        <!-- <span class="badge bg-light text-dark" style="font-size: .95rem;">
                            Amount: ₹{{ number_format($subscription->price, 2) }}
                        </span> -->
                    </div>
                    <!-- <p class="mb-0 mt-2" style="opacity:.9;">Complete your payment</p> -->
                </div>

                <div class="card-body p-4">

                    <div class="border rounded p-3 mb-4" style="background:#f9fafb;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-receipt text-success" style="margin-right:0.3rem;"></i>
                            <strong class="mb-0">Order Summary</strong>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Plan : {{ $subscription->name }}</span>
                                    <!-- <span class="fw-semibold">{{ $subscription->name }}</span> -->
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Amount : ₹{{ number_format($subscription->price, 2) }}</span>
                                    <!-- <span class="fw-semibold">₹{{ number_format($subscription->price, 2) }}</span> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('subscription.payment.callback') }}" method="POST" id="payment-form">
                        @csrf
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_order_id" value="{{ $order['id'] }}">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">

                        <div class="text-center">
                            <button type="button" id="pay-button" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-lock" style="margin-right:0.3rem;"></i>Pay ₹{{ number_format($subscription->price, 2) }} Securely
                            </button>
                            <div class="form-text mt-2">
                                You’ll be redirected to Razorpay to complete your payment.
                            </div>
                        </div>
                    </form>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted" style="font-size: .9rem;">
                            <i class="fas fa-shield-alt me-1"></i> 100% secure payments powered by Razorpay
                        </div>
                        <a href="{{ route('subscription.options') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Options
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
        // Prevent double clicks
        payButton.disabled = true;
        const originalHtml = payButton.innerHTML;
        payButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Opening Checkout...';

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
                "email": "{{ $user->email ?? '' }}",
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
                    // Handle modal close as failed payment
                    fetch('{{ route("subscription.payment.callback") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            razorpay_order_id: '{{ $order["id"] }}',
                            payment_failed: true,
                            error_code: 'dismissed',
                            error_description: 'User closed the payment modal'
                        })
                    }).then(res => res.json())
                      .then(data => {
                          if(data.redirect) window.location.href = data.redirect;
                          payButton.disabled = false;
                          payButton.innerHTML = originalHtml;
                      }).catch(err => {
                          console.error('Error marking payment as failed', err);
                          alert('Payment was not completed. Please try again.');
                          payButton.disabled = false;
                          payButton.innerHTML = originalHtml;
                      });
                }
            }
        };
        
        const rzp = new Razorpay(options);

        // Explicit Razorpay failed payment callback
        rzp.on('payment.failed', function(response){
            fetch('{{ route("subscription.payment.callback") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    razorpay_payment_id: response.error.metadata.payment_id || '',
                    razorpay_order_id: '{{ $order["id"] }}',
                    razorpay_signature: '',
                    payment_failed: true,
                    error_code: response.error.code,
                    error_description: response.error.description
                })
            }).then(res => res.json())
              .then(data => {
                  if(data.redirect) window.location.href = data.redirect;
                  payButton.disabled = false;
                  payButton.innerHTML = originalHtml;
              }).catch(err => {
                  console.error('Error marking payment as failed', err);
                  alert('Payment failed. Please try again.');
                  payButton.disabled = false;
                  payButton.innerHTML = originalHtml;
              });
        });

        rzp.open();
    });
});
</script>

@endsection
