@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>{{ __('ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳು/Subscription Plans') }}</h4>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Current Active Subscriptions -->
                    <!-- @if(auth()->user()->activeSubscriptions()->count() > 0)
                        <div class="alert alert-info mb-4">
                            <h6><i class="fas fa-info-circle"></i> ನಿಮ್ಮ ಪ್ರಸ್ತುತ ಸಕ್ರಿಯ ಚಂದಾದಾರಿಕೆಗಳು/ Your Current Active Subscriptions</h6>
                            <div class="row">
                                @foreach(auth()->user()->activeSubscriptions()->with('subscription')->get() as $activeSub)
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>
                                                <strong>{{ $activeSub->subscription->name }}</strong>
                                                <small class="text-muted d-block">{{ ucfirst($activeSub->subscription->type) }}</small>
                                            </span>
                                            <h2 class="badge bg-success">
                                                Active until {{ $activeSub->end_date->format('M d, Y') }}
                                            </h2>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif -->

                    @if($subscriptions->count() > 0)
                        <div class="row">
                            @foreach($subscriptions as $subscription)
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <div class="mb-3">
                                                @if($subscription->type === 'online')
                                                    <i class="fas fa-laptop fa-3x text-primary"></i>
                                                @else
                                                    <i class="fas fa-newspaper fa-3x text-success"></i>
                                                @endif
                                            </div>
                                            
                                            <h5 class="card-title">
                                                {{ $subscription->name }}
                                                <!-- <span class="badge badge-{{ $subscription->type === 'online' ? 'primary' : 'success' }}">
                                                    {{ ucfirst($subscription->type) }}
                                                </span> -->
                                            </h5>
                                            
                                            <!-- <p class="card-text text-muted">{{ $subscription->notes }}</p> -->
                                            
                                            <div class="mb-3">
                                                <h3 class="text-success">₹{{ number_format($subscription->price, 2) }}</h3>
                                                <small class="text-muted">
                                                    Valid: {{ $subscription->start_date->format('M d, Y') }} - {{ $subscription->end_date->format('M d, Y') }}
                                                </small>
                                            </div>
                                            
                                            <a href="{{ route('subscription.form', ['subscription_id' => $subscription->id]) }}" 
                                               class="btn btn-{{ $subscription->type === 'online' ? 'primary' : 'success' }} btn-lg">
                                                <i class="fas fa-credit-card"></i> Subscribe
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            @if(\App\Models\MasterSubscription::where('status', 'Active')->count() == 0)
                                <!-- No plans uploaded by admin -->
                                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                                <h5 class="text-warning">ಯೋಜನೆಗಳು ಲಭ್ಯವಿಲ್ಲ/No Plans Available</h5>
                                <!-- <p class="text-muted">ನಿರ್ವಾಹಕರು ಇನ್ನೂ ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳನ್ನು ಅಪ್ಲೋಡ್ ಮಾಡಿಲ್ಲ. ದಯವಿಟ್ಟು ಸ್ವಲ್ಪ ಸಮಯದ ನಂತರ ಮತ್ತೆ ಪ್ರಯತ್ನಿಸಿ.</p>
                                <p class="text-muted"><strong>Administrator has not uploaded any subscription plans yet. Please try again later.</strong></p> -->
                                <div class="d-flex justify-content-center gap-2" style="gap:12px;">
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                                    </a>
                                </div>
                            @else
                                <!-- User has all available plans -->
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h5 class="text-success">ನೋಂದಣಿ ಯಶಸ್ವಿಯಾಗಿದೆ/Registration Successful!</h5>
                                <!-- <p class="text-muted">ನೀವು ಈಗಾಗಲೇ ಆನ್ಲೈನ್ ಮತ್ತು ಆಫ್ಲೈನ್ ಯೋಜನೆಗಳಿಗೆ ಚಂದಾದಾರರಾಗಿದ್ದೀರಿ./You have already subscribed to both online and offline plans.</p> -->
                                <div class="d-flex justify-content-center gap-2" style="gap:12px;">
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                                    </a>
                                    @if(auth()->user()->activeSubscriptions()->whereHas('subscription', function($q) { $q->where('type', 'online'); })->exists())
                                        <a href="{{ route('papers.index') }}" class="btn btn-success">
                                            <i class="fas fa-file-pdf"></i> View Papers
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
