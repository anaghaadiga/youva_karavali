@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>{{ __('Online Subscription - ') }}{{ $subscription->name }}</h4>
                    <p class="mb-0">Price: ₹{{ $subscription->price }}</p>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('subscription.online') }}">
                        @csrf
                        <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">

                        <div class="alert alert-info">
                            <h5><i class="fas fa-laptop"></i> Online Subscription Benefits</h5>
                            <ul class="mb-0">
                                <li>Access to digital papers online</li>
                                <li>Download PDF versions</li>
                                <li>Read on any device</li>
                                <li>No physical delivery required</li>
                            </ul>
                        </div>

                        <h5 class="mb-3">Referral Code (Optional)</h5>
                        
                        <div class="row mb-3">
                            <label for="referral_code" class="col-md-4 col-form-label text-md-end">{{ __('Referral Code') }}</label>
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

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="terms_accepted" id="terms_accepted" required>
                                    <label class="form-check-label" for="terms_accepted">
                                        I agree to the <a href="#" target="_blank">Terms and Conditions</a>
                                    </label>
                                </div>
                                @error('terms_accepted')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Proceed to Payment') }}
                                </button>
                                <a href="{{ route('subscription.options') }}" class="btn btn-secondary">
                                    {{ __('Back') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
