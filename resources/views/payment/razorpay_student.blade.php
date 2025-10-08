@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-credit-card"></i> Complete Payment
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5>{{ $subscription->name }}</h5>
                        <p class="text-muted">Amount: ₹{{ number_format($subscription->price, 2) }}</p>
                        <p class="text-muted">Valid: {{ $subscription->start_date->format('M d, Y') }} - {{ $subscription->end_date->format('M d, Y') }}</p>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        You will be redirected to Razorpay for secure payment processing.
                    </div>

                    <form id="payment-form" action="{{ route('student.payment.success') }}" method="POST">
                        @csrf
                        <input type="hidden" name="razorpay_order_id" value="{{ $order['id'] }}">
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                        
                        <div class="d-grid">
                            <button type="button" id="pay-button" class="btn btn-success btn-lg">
                                <i class="fas fa-lock"></i> Pay ₹{{ number_format($subscription->price, 2) }}
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('student.subscribe') }}" class="btn btn-link">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const options = {
        key: "{{ config('services.razorpay.key') }}",
        amount: {{ $order['amount'] }},
        currency: "{{ $order['currency'] }}",
        name: "News Portal",
        description: "Student Subscription",
        order_id: "{{ $order['id'] }}",
        handler: function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('payment-form').submit();
        },
        theme: { color: "#0d6efd" }
    };
    document.getElementById('pay-button').onclick = function(e){
        const rzp = new Razorpay(options);
        rzp.open();
        e.preventDefault();
    }
</script>
@endsection
