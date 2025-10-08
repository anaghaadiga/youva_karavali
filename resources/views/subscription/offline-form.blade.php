@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>{{ __('Offline Subscription - ') }}{{ $subscription->name }}</h4>
                    <p class="mb-0">Price: ₹{{ $subscription->price }}</p>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('subscription.offline') }}">
                        @csrf
                        <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">

                        <h5 class="mb-3">Delivery Address</h5>
                        
                        <div class="row mb-3">
                            <label for="house_number" class="col-md-4 col-form-label text-md-end">{{ __('ಮನೆ ನಂ./House Number') }}</label>
                            <div class="col-md-6">
                                <input id="house_number" type="text" class="form-control @error('house_number') is-invalid @enderror" 
                                       name="house_number" value="{{ old('house_number') }}" required>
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
                                       name="place" value="{{ old('place') }}" required>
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
                                       name="road" value="{{ old('road') }}">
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
                                       name="block" value="{{ old('block') }}">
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
                                       name="village" value="{{ old('village') }}" required>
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
                                       name="taluk" value="{{ old('taluk') }}" required>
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
                                       name="district" value="{{ old('district') }}" required>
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
                                       name="state" value="{{ old('state') }}" required>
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
                                       name="pincode" value="{{ old('pincode') }}" required>
                                @error('pincode')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3">ಉಲ್ಲೇಖದಾರರ ಐಡಿ/Referral Code (Optional)</h5>
                        
                        <div class="row mb-3">
                            <label for="referral_code" class="col-md-4 col-form-label text-md-end">{{ __('Referral Code') }}</label>
                            <div class="col-md-6">
                                <input id="referral_code" type="text" class="form-control @error('referral_code') is-invalid @enderror" 
                                       name="referral_code" value="{{ old('referral_code') }}">
                                @error('referral_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- <div class="row mb-3">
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
                        </div> -->

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-success">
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
