@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Welcome, {{ Auth::user()->name }}!</h2>
                <div class="d-flex align-items-center">
                    <div class="text-muted mr-3">
                        <i class="fas fa-user-check"></i> Subscriber Dashboard
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            @if(isset($availablePlans) && $availablePlans->count())
                <div class="alert alert-info d-flex align-items-center justify-content-between" role="alert">
                    <div>
                        <i class="fas fa-bell mr-2"></i>
                        New subscription plans are available. Click to explore and subscribe.
                    </div>
                    <a href="{{ route('subscription.options') }}" class="btn btn-style btn-primary btn-sm">
                        <i class="fa fa-arrow-right mr-1"></i> Choose Subscription
                    </a>
                </div>
            @endif

            @if($activeSubscriptions->isEmpty())
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h5 class="card-title">Get Access to Papers</h5>
                        <p class="card-text">Choose your subscription type and get access to papers and study materials.</p>
                        <a href="{{ route('subscription.options') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-credit-card"></i> Choose Subscription
                        </a>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Competitions Section -->
            <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-trophy mr-2"></i>Participate in Competitions</h5>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">
                        Showcase your talents and win exciting prizes!
                    </h5>
                    <p class="card-text text-muted">Join exciting competitions and showcase your talents!</p>
                    <div class="d-flex justify-content-center" style="gap: 15px;">
                        <a href="{{ route('competitions.index') }}" class="btn btn-warning">
                            <i class="fas fa-list"></i> Browse Competitions
                        </a>
                        <a href="{{ route('competitions.my-submissions') }}" class="btn btn-info">
                            <i class="fas fa-file-alt"></i> My Submissions
                        </a>
                    </div>
                </div>
            </div>

            @foreach($activeSubscriptions as $userSubscription)
                <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                    <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-newspaper mr-2"></i>
                            <h5 class="mb-0">{{ $userSubscription->subscription->name }}</h5>
                            <span class="badge bg-light text-dark ml-auto">Valid: {{ $userSubscription->start_date->format('M d, Y') }} - {{ $userSubscription->end_date->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($userSubscription->subscription->papers->count() > 0)
                            <div class="row">
                                @foreach($userSubscription->subscription->papers as $paper)
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100 border-0 shadow-sm">
                                            <div class="card-body text-center p-4">
                                                <div class="mb-3">
                                                    <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                                </div>
                                                <h6 class="card-title">{{ $paper->month_name }} {{ $paper->year }}</h6>
                                                <p class="card-text text-muted small">
                                                    Monthly Paper
                                                </p>
                                                <a href="{{ route('subscriber.view', $paper->id) }}" 
                                                   class="btn btn-style btn-primary btn-sm w-100">
                                                    <i class="fas fa-eye"></i> View PDF
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No papers available yet</h5>
                                <p class="text-muted">Papers will be uploaded by the admin soon.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            @if($activeSubscriptions->count() > 1)
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    You have multiple active subscriptions. All available papers are shown above.
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.fa-file-pdf {
    opacity: 0.8;
}

.btn-outline-primary:hover .fa-download {
    animation: bounce 0.6s;
}

@keyframes bounce {
    0%, 20%, 60%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    80% {
        transform: translateY(-5px);
    }
}
</style>
@endsection
