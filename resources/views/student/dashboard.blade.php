@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Welcome, {{ Auth::user()->name }}!</h2>
                <div class="d-flex align-items-center">
                    <div class="text-muted mr-3">
                        <i class="fas fa-graduation-cap"></i> Student Dashboard
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(isset($availablePlans) && $availablePlans->count())
                <div class="alert alert-info d-flex align-items-center justify-content-between" role="alert">
                    <div>
                        <i class="fas fa-bell mr-2"></i>
                        New subscription plans are available. Click to explore and subscribe.
                    </div>
                    <a href="{{ route('subscribe.form') }}" class="btn btn-style btn-primary btn-sm">
                        <i class="fa fa-arrow-right mr-1"></i> Go to Subscribe
                    </a>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($showSubscribeButton)
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h5 class="card-title">Get Access to Study Materials</h5>
                        <p class="card-text">Choose your subscription type and get access to papers and study materials.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('subscription.options') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-credit-card"></i> Choose Subscription
                            </a>
                            <a href="{{ route('student.subscribe') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-graduation-cap"></i> Student Plans
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Competitions Section -->
            <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-trophy mr-2"></i>Participate in Competitions</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text text-muted">Join exciting competitions and showcase your talents!</p>
                    <div class="d-flex justify-content-center" style="gap:12px;">
                        <a href="{{ route('competitions.index') }}" class="btn btn-warning">
                            <i class="fas fa-list"></i> Browse Competitions
                        </a>
                        <a href="{{ route('competitions.my-submissions') }}" class="btn btn-info">
                            <i class="fas fa-file-alt"></i> My Submissions
                        </a>
                    </div>
                </div>
            </div>

            <!-- Article Upload Section -->
            <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-file-upload mr-2"></i>Upload Your Articles</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text text-muted">Share your articles, research papers, or study materials with the community.</p>
                    <div class="d-flex justify-content-center" style="gap:12px;">
                        <a href="{{ route('student.article.upload') }}" class="btn btn-success">
                            <i class="fas fa-upload"></i> Upload Article
                        </a>
                        <a href="{{ route('student.article.upload') }}#my-articles" class="btn btn-outline-primary">
                            <i class="fas fa-folder-open"></i> My Articles
                        </a>
                    </div>
                </div>
            </div>

            @if($activeSubscriptions->isNotEmpty())
                @foreach($activeSubscriptions as $userSubscription)
                    <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                        <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                            <h5 class="mb-0"><i class="fas fa-newspaper mr-2"></i>{{ $userSubscription->subscription->name }}</h5>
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
                                                    <p class="card-text text-muted small">Monthly Paper</p>
                                                    <a href="{{ route('student.view', $paper->id) }}" 
                                                       class="btn btn-style btn-primary btn-sm w-100">
                                                        <i class="fas fa-eye"></i> View PDF
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    No papers are available for this subscription yet.
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif

            {{-- Removed available plans grid; banner at top is sufficient --}}
        </div>
    </div>
</div>
@endsection
