@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <h4>{{ $subscription->name }} - {{ ucfirst($subscription->type) }} Subscription</h4>
                    <p class="mb-0">Price: ₹{{ number_format($subscription->price, 2) }}</p>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('subscription.process') }}">
                        @csrf
                        <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
                        <input type="hidden" name="subscription_type" value="{{ $subscription->type }}">

                        @if($subscription->type === 'offline')
                            <h5 class="mb-3">Delivery Address</h5>
                            
                            <div class="row mb-3">
                                <label for="house_number" class="col-md-4 col-form-label text-md-end">{{ __('ಮನೆ ನಂ./House Number') }}</label>
                                <div class="col-md-6">
                                    <input id="house_number" type="text" class="form-control @error('house_number') is-invalid @enderror" 
                                           name="house_number" value="{{ old('house_number', $userDetails->house_number ?? '') }}" required>
                                    @error('house_number')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="place" class="col-md-4 col-form-label text-md-end">{{ __('ಊರು/Village') }}</label>
                                <div class="col-md-6">
                                    <input id="place" type="text" class="form-control @error('place') is-invalid @enderror" 
                                           name="place" value="{{ old('place', $userDetails->place ?? '') }}" required>
                                    @error('place')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="road" class="col-md-4 col-form-label text-md-end">{{ __('ರಸ್ತೆ/ Road') }}</label>
                                <div class="col-md-6">
                                    <input id="road" type="text" class="form-control @error('road') is-invalid @enderror" 
                                           name="road" value="{{ old('road', $userDetails->road ?? '') }}">
                                    @error('road')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="block" class="col-md-4 col-form-label text-md-end">{{ __('ಬ್ಲಾಕ್/Block') }}</label>
                                <div class="col-md-6">
                                    <input id="block" type="text" class="form-control @error('block') is-invalid @enderror" 
                                           name="block" value="{{ old('block', $userDetails->block ?? '') }}" required>
                                    @error('block')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="village" class="col-md-4 col-form-label text-md-end">{{ __('ಗ್ರಾಮ/ನಗರಸಭೆ/ Village/Municipality') }}</label>
                                <div class="col-md-6">
                                    <input id="village" type="text" class="form-control @error('village') is-invalid @enderror" 
                                           name="village" value="{{ old('village', $userDetails->village ?? '') }}" required>
                                    @error('village')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="taluk" class="col-md-4 col-form-label text-md-end">{{ __('ತಾಲ್ಲೂಕು/Taluk') }}</label>
                                <div class="col-md-6">
                                    <input id="taluk" type="text" class="form-control @error('taluk') is-invalid @enderror" 
                                           name="taluk" value="{{ old('taluk', $userDetails->taluk ?? '') }}" required>
                                    @error('taluk')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="district" class="col-md-4 col-form-label text-md-end">{{ __('ಜಿಲ್ಲೆ/ District') }}</label>
                                <div class="col-md-6">
                                    <input id="district" type="text" class="form-control @error('district') is-invalid @enderror" 
                                           name="district" value="{{ old('district', $userDetails->district ?? '') }}" required>
                                    @error('district')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="state" class="col-md-4 col-form-label text-md-end">{{ __('ರಾಜ್ಯ/State') }}</label>
                                <div class="col-md-6">
                                    <input id="state" type="text" class="form-control @error('state') is-invalid @enderror" 
                                           name="state" value="{{ old('state', $userDetails->state ?? '') }}" required>
                                    @error('state')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="pincode" class="col-md-4 col-form-label text-md-end">{{ __('ಪಿನ್ಕೋಡ್/Pincode') }}</label>
                                <div class="col-md-6">
                                    <input id="pincode" type="text" class="form-control @error('pincode') is-invalid @enderror" 
                                           name="pincode" value="{{ old('pincode', $userDetails->pincode ?? '') }}" required>
                                    @error('pincode')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <hr>
                        @endif

                        <h5 class="mb-3">Referral Code (Optional)</h5>
                        
                        <div class="row mb-3">
                            <label for="referral_code" class="col-md-4 col-form-label text-md-end">{{ __('ಉಲ್ಲೇಖದಾರರ ಐಡಿ/Referral Code') }}</label>
                            <div class="col-md-6">
                                <input id="referral_code" type="text" class="form-control @error('referral_code') is-invalid @enderror" 
                                       name="referral_code" value="{{ old('referral_code') }}">
                                <small class="form-text text-muted">Enter a referral code if you have one</small>
                                @error('referral_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <!-- Terms and Conditions -->
                        <h5 class="mb-3">Terms and Conditions</h5>
                        <div class="alert alert-info">
                            <h6>Subscription Terms:</h6>
                            <ul class="mb-2">
                                <li>Subscription is valid from {{ $subscription->start_date->format('M d, Y') }} to {{ $subscription->end_date->format('M d, Y') }}</li>
                                <li>Payment is non-refundable once processed</li>
                                <li>Access to content is subject to subscription validity</li>
                                @if($subscription->type === 'offline')
                                    <li>Physical delivery will be made to the provided address</li>
                                    <li>Delivery starts from the next month after successful payment</li>
                                @else
                                    <li>Digital access will be provided immediately after payment</li>
                                    <li>Content can be accessed online through your dashboard</li>
                                @endif
                            </ul>
                            <p class="mb-0"><strong>By proceeding with payment, you agree to these terms and conditions.</strong></p>
                        </div>

                        <div class="row mb-0">
                            <div class="col text-center">
                                <div class="d-inline-flex align-items-center justify-content-center" style="gap:12px;">
                                    <button type="submit" class="btn btn-{{ $subscription->type === 'online' ? 'primary' : 'success' }} btn-md">
                                        <i class="fas fa-credit-card"></i> ಪಾವತಿ/Payment
                                    </button>
                                    <a href="{{ route('subscription.options') }}" class="btn btn-secondary btn-md">
                                        <i class="fas fa-arrow-left"></i> Back to Plans
                                    </a>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
