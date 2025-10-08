<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Register Others</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { background-color: #f8f9fa; }
        .payment-container { max-width: 600px; margin: 2rem auto; }
        .payment-card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .payment-header { background: linear-gradient(120deg, #28a745, #20c997); color: white; }
        .user-info { background: #f8f9fa; border-radius: 8px; padding: 1rem; }
        .amount-display { font-size: 2rem; font-weight: bold; color: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-container">
            <div class="card payment-card">
                <div class="card-header payment-header text-center">
                    <h4 class="mb-0"><i class="fas fa-credit-card mr-2" style="margin-right:0.3rem;"></i>Complete Registration Payment</h4>
                </div>
                
                <div class="card-body">
                    <!-- User Information -->
                    <div class="user-info mb-4">
                        <h6 class="text-muted mb-3">Registering User:</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Name:</strong> {{ $newUser->name }}<br>
                                <strong>Phone:</strong> {{ $newUser->phone }}
                            </div>
                            <!-- <div class="col-md-6">
                                @if($newUser->email)
                                    <strong>Email:</strong> {{ $newUser->email }}<br>
                                @endif
                                <strong>Password:</strong> <code>{{ $password }}</code>
                            </div> -->
                        </div>
                    </div>

                    <!-- Subscription Details -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Subscription Details:</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">{{ $offlinePlan->name }}</h5>
                                <small class="text-muted">{{ ucfirst($offlinePlan->type) }} Subscription</small>
                                
                            </div>
                            <div class="text-right">
                                <div class="amount-display">₹{{ number_format($offlinePlan->price, 2) }}</div>
                                <small class="text-muted">
                                    Valid: {{ $offlinePlan->start_date->format('M d, Y') }} - {{ $offlinePlan->end_date->format('M d, Y') }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3">Terms and Conditions</h5>
                        <div class="alert alert-info">
                            <h6>Subscription Terms:</h6>
                            <ul class="mb-2">
                                <li>Subscription is valid from {{ $offlinePlan->start_date->format('M d, Y') }} to {{ $offlinePlan->end_date->format('M d, Y') }}</li>
                                <li>Payment is non-refundable once processed</li>
                                <li>Access to content is subject to subscription validity</li>
                                
                                    <li>Physical delivery will be made to the provided address</li>
                                    <li>Delivery starts from the next month after successful payment</li>
                                
                            </ul>
                            <p class="mb-0"><strong>By proceeding with payment, you agree to these terms and conditions.</strong></p>
                        </div>

                    <!-- Payment Button -->
                    <div class="text-center">
                        <button id="pay-button" class="btn btn-success btn-lg">
                            <i class="fas fa-credit-card mr-2" style="margin-right:0.3rem;"></i>Pay ₹{{ number_format($offlinePlan->price, 2) }}
                        </button>
                        <p class="text-muted mt-3">
                            <small>You will be redirected to Razorpay for secure payment</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        console.log('Payment page loaded');
        console.log('Order data:', @json($order));
        console.log('User data:', @json($newUser));
        console.log('Plan data:', @json($offlinePlan));
        
        document.getElementById('pay-button').onclick = function (e) {
            e.preventDefault();
            console.log('Pay button clicked');
            
            var options = {
                "key": "{{ config('services.razorpay.key') }}",
                "amount": {{ $order['amount'] }},
                "currency": "{{ $order['currency'] }}",
                "name": "{{ config('app.name') }}",
                "description": "Registration for {{ $newUser->name }} - {{ $offlinePlan->name }}",
                "image": "{{ asset('images/yk-logo.jpg') }}",
                "order_id": "{{ $order['id'] }}",
                "handler": function (response) {
                    console.log('Payment success:', response);
                    // Redirect to callback with payment details
                    window.location.href = "{{ route('register.others.payment.callback.get') }}?razorpay_payment_id=" + response.razorpay_payment_id + "&razorpay_order_id=" + response.razorpay_order_id + "&razorpay_signature=" + response.razorpay_signature;
                },
                "prefill": {
                    "name": "{{ auth()->user()->name }}",
                    "email": "{{ auth()->user()->email ?? '' }}",
                    "contact": "{{ auth()->user()->phone }}"
                },
                "notes": {
                    "user_id": "{{ $newUser->id }}",
                    "subscription_id": "{{ $userSubscription->id }}",
                    "referred_by": "{{ auth()->user()->id }}",
                    "type": "register_others"
                },
                "theme": {
                    "color": "#28a745"
                }
            };

            console.log('Razorpay options:', options);
            var rzp = new Razorpay(options);
            console.log('Razorpay instance created:', rzp);
            
            rzp.on('payment.failed', function (response) {
                console.log('Payment failed:', response);
                const requestData = {
                    razorpay_payment_id: response.error.metadata.payment_id || '',
                    razorpay_order_id: '{{ $order["id"] }}',
                    razorpay_signature: '',
                    payment_failed: true,
                    error_code: response.error.code,
                    error_description: response.error.description
                };
                
                fetch('{{ route("register.others.payment.callback") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(requestData)
                }).then(function(response) {
                    return response.json();
                }).then(function(data) {
                    console.log('Payment failure response:', data);
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        // Fallback redirect
                        window.location.href = "{{ route('register.others.my-referrals') }}";

                    }
                }).catch(function(error) {
                    console.error('Error:', error);
                    alert('Payment failed. Please try again.');
                    window.location.href = "{{ route('register.others.my-referrals') }}";

                });
            });

            rzp.on('payment.dismissed', function() {
                console.log('Payment dismissed');
                fetch('{{ route("register.others.payment.callback") }}', {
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
                      console.log('Payment dismissed response:', data);
                      if(data.redirect) {
                          window.location.href = data.redirect; 
                      } else {
                          window.location.href = "{{ route('register.others.my-referrals') }}";

                      }
                  })
                  .catch(error => {
                      console.error('Error:', error);
                      alert('Payment cancelled. Please try again.');
                      window.location.href = "{{ route('register.others.my-referrals') }}";

                  });
            });

            console.log('Opening Razorpay checkout');
            rzp.open();
        };
    </script>
</body>
</html>
