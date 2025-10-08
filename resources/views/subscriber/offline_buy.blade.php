@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <div class="d-flex align-items-center">
                        <span class="fa fa-paper-plane mr-3"></span>
                        <h4 class="mb-0">Buy Physical Paper</h4>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($plan)
                    <div class="mb-4">
                        <div class="card border-0 shadow-sm overflow-hidden">
                            <div class="px-4 py-3" style="background: linear-gradient(120deg,#64748b,#0ea5e9); color:#fff;">
                                <div class="d-flex align-items-center">
                                    <span class="fa fa-file-pdf-o mr-3"></span>
                                    <h5 class="mb-0">{{ $plan->name }}</h5>
                                    <span class="badge bg-light text-dark ml-auto">Offline</span>
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="display-6" style="font-weight:700;">₹{{ number_format($plan->price, 2) }}</div>
                                    <div class="ml-auto text-muted">
                                        <span class="badge bg-secondary mr-2">{{ \Illuminate\Support\Carbon::parse($plan->start_date)->format('M d, Y') }}</span>
                                        to
                                        <span class="badge bg-secondary ml-2">{{ \Illuminate\Support\Carbon::parse($plan->end_date)->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                        <div class="alert alert-warning">No active offline plan is available right now.</div>
                    @endif
                    <form method="POST" action="{{ route('offline.buy.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                            @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (optional)</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control">{{ old('address') }}</textarea>
                            @error('address')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        @if($plan)
                            <input type="hidden" name="master_sub_id" value="{{ $plan->id }}">
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Referral Code (optional)</label>
                            <input type="text" name="referral_code" class="form-control" value="{{ old('referral_code') }}">
                            @error('referral_code')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-style btn-primary w-100">
                            <span class="fa fa-lock mr-2"></span>Proceed to Pay
                            <span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection


