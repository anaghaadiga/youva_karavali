@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Subscribe to Access Papers</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(isset($error))
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $error }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($currentSubscription)
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $currentSubscription->name }}</strong><br>
                                    Valid: {{ \Illuminate\Support\Carbon::parse($currentSubscription->start_date)->format('M d, Y') }} - {{ \Illuminate\Support\Carbon::parse($currentSubscription->end_date)->format('M d, Y') }}
                                </div>
                                <div class="fs-5">₹{{ number_format($currentSubscription->price, 2) }}</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('student.subscribe.submit') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="referral_code" class="form-label">Referral Code (optional)</label>
                                <input type="text" class="form-control @error('referral_code') is-invalid @enderror" 
                                       id="referral_code" name="referral_code" value="{{ old('referral_code') }}">
                                @error('referral_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Pay ₹{{ number_format($currentSubscription->price, 2) }} with Razorpay
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
                            <h5>Subscription Not Available</h5>
                            <p class="text-muted">Please contact the administrator to set up subscriptions.</p>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
