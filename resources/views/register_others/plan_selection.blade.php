@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-list-alt mr-2"></i>Choose Subscription Plan for {{ $newUser->name }}</h4>
                        <!-- <a href="{{ route('register.others.form') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Registration
                        </a> -->
                    </div>
                </div>

                <div class="card-body">
                    <!-- User Information -->
                    <div class="alert alert-info mb-4">
                        <h6><i class="fas fa-user mr-2"></i>User Details</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Name:</strong> {{ $newUser->name }}<br>
                                <strong>Phone:</strong> {{ $newUser->phone }}
                            </div>
                            <div class="col-md-6">
                                @if($newUser->email)
                                    <strong>Email:</strong> {{ $newUser->email }}<br>
                                @endif
                                <!-- <strong>Password:</strong> <code>{{ $password }}</code> -->
                            </div>
                        </div>
                    </div>

                    <!-- Plan Selection -->
                    <!-- <h6 class="text-muted mb-3">Select a subscription plan:</h6> -->
                    
                    <div class="row">
                        @foreach($offlinePlans as $plan)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-newspaper fa-3x text-success"></i>
                                        </div>
                                        
                                        <h5 class="card-title">
                                            {{ $plan->name }}
                                            <!-- <span class="badge badge-success">
                                                {{ ucfirst($plan->type) }}
                                            </span> -->
                                        </h5>
                                        
                                        <!-- <p class="card-text text-muted">{{ $plan->notes }}</p> -->
                                        
                                        <div class="mb-3">
                                            <h3 class="text-success">₹{{ number_format($plan->price, 2) }}</h3>
                                            <small class="text-muted">
                                                Valid: {{ $plan->start_date->format('M d, Y') }} - {{ $plan->end_date->format('M d, Y') }}
                                            </small>
                                        </div>
                                        
                                        <form method="POST" action="{{ route('register.others.plan.process') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                            <button type="submit" class="btn btn-success btn-lg">
                                                <i class="fas fa-credit-card mr-2"></i>Proceed to Payment
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>
@endsection
