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
                    <div class="mb-3">
                        <h5 class="mb-1">{{ $subscription->name }}</h5>
                        <p class="text-muted mb-0">Amount: ₹{{ number_format($subscription->price, 2) }}</p>
                    </div>

                    <form id="payment-form" action="{{ route('offline.payment.success') }}" method="POST">
                        @csrf
                        <input type="hidden" name="razorpay_order_id" value="{{ $order['id'] }}">
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">

                        <button type="button" id="pay-button" class="btn btn-style btn-primary w-100" style="font-size:18px; padding:14px 18px;">
                            <i class="fa fa-lock mr-2"></i>Pay ₹{{ number_format($subscription->price, 2) }}<span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('offline.buy') }}" class="btn btn-outline-secondary btn-sm"><i class="fa fa-arrow-left mr-1"></i>Back</a>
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
        description: "Offline Subscription",
        order_id: "{{ $order['id'] }}",
        handler: function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('payment-form').submit();
        },
        theme: { color: "#0ea5e9" }
    };
    document.getElementById('pay-button').onclick = function(e){
        const rzp = new Razorpay(options);
        rzp.open();
        e.preventDefault();
    }
</script>
@endsection


