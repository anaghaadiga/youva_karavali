@extends('layouts.app')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h3 class="title-w3l mb-3">Your Active Subscription</h3>
    @if($activeSubscription)
        <div class="card mb-4 shadow-sm border-0 overflow-hidden">
            <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                <div class="d-flex align-items-center">
                    <span class="fa fa-bolt mr-3" style="font-size:24px"></span>
                    <h5 class="mb-0">{{ $activeSubscription->subscription->name }}</h5>
                    <span class="badge bg-light text-dark ml-auto">Active</span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <span class="badge bg-dark text-light mr-2 mb-2"><span class="fa fa-calendar mr-1"></span>From {{ $activeSubscription->start_date->format('d M Y') }}</span>
                    <span class="badge bg-dark text-light mb-2"><span class="fa fa-flag-checkered mr-1"></span>To {{ $activeSubscription->end_date->format('d M Y') }}</span>
                </div>
                <ul class="list-unstyled small text-muted mb-0">
                    <li class="mb-1"><span class="fa fa-check text-success mr-2"></span>Full access to current subscription content</li>
                    <li><span class="fa fa-clock-o text-primary mr-2"></span>New purchases auto-activate after this ends</li>
                </ul>
            </div>
        </div>
        <div class="alert alert-info d-flex align-items-start" style="border-left: 4px solid #0ea5e9;">
            <span class="fa fa-info-circle mr-2 mt-1"></span>
            <div>
                You can purchase another plan now. It will automatically activate after your current plan expires.
            </div>
        </div>
    @else
        <p class="text-muted">No active subscription.</p>
    @endif

    @if($pendingSubscriptions->count())
        <h3 class="title-w3l mb-3">Scheduled Subscriptions</h3>
        <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
            @foreach($pendingSubscriptions as $ps)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 overflow-hidden">
                    <div class="px-4 py-3" style="background: linear-gradient(120deg,#64748b,#0ea5e9); color:#fff;">
                        <div class="d-flex align-items-center">
                            <span class="fa fa-clock-o mr-3"></span>
                            <h5 class="mb-0">{{ $ps->subscription->name }}</h5>
                            <span class="badge bg-dark ml-auto">Pending</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-2 text-muted">Starts: {{ $ps->start_date->format('d M Y') }}</div>
                        <div class="text-muted">Ends: {{ $ps->end_date->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <h3 class="title-w3l mb-3">Available Plans</h3>
    <div class="row row-cols-1 row-cols-md-3 g-3">
        @forelse($availableSubscriptions as $plan)
        <div class="col">
            <div class="card h-100 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <div class="d-flex align-items-center">
                        <span class="fa fa-file-pdf-o mr-3"></span>
                        <h5 class="mb-0">{{ $plan->name }}</h5>
                        <span class="badge bg-light text-dark ml-auto">Online</span>
                    </div>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <div class="display-6 mb-2" style="font-weight:700;">₹ {{ number_format($plan->price, 2) }}</div>
                    <div class="mb-3 text-muted"><span class="badge bg-secondary">{{ $plan->start_date->format('d M Y') }}</span> &nbsp;to&nbsp; <span class="badge bg-secondary">{{ $plan->end_date->format('d M Y') }}</span></div>
                    <ul class="list-unstyled small text-muted mb-4">
                        <li class="mb-1"><span class="fa fa-check text-success mr-2"></span>Access to all monthly papers</li>
                        <li class="mb-1"><span class="fa fa-check text-success mr-2"></span>Downloadable PDFs</li>
                        <li><span class="fa fa-check text-success mr-2"></span>Auto-activation after current plan</li>
                    </ul>
                    <form method="POST" action="{{ route('subscribe.submit') }}" class="mt-auto">
                        @csrf
                        <input type="hidden" name="subscription_id" value="{{ $plan->id }}">
                        <button type="submit" class="btn btn-style btn-primary w-100">
                            <span class="fa fa-shopping-cart mr-2"></span>Buy Now
                            <span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <p class="text-muted">No plans available.</p>
        @endforelse
    </div>
</div>
@endsection


