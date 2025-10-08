@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Welcome, {{ Auth::user()->name }}!</h2>
                <!-- <div class="d-flex align-items-center">
                    <div class="text-muted mr-3">
                        <i class="fas fa-user"></i> {{ ucfirst(str_replace('_', ' ', $userRole)) }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div> -->
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="alert"></button> -->
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="alert"></button> -->
                </div>
            @endif

            @if(request('payment') == 'failed')
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ request('message') }}
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="alert"></button> -->
                </div>
            @endif


            @if(session('registration_success'))
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-center align-items-center" style="min-height:200px;">
                            <div class="text-center">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h5 class="text-success">ನೋಂದಣಿ ಯಶಸ್ವಿಯಾಗಿದೆ / Registration Successful!</h5>
                            </div>
                        </div>
                    </div>
                </div>

            @endif


            <div class="alert alert-info d-flex align-items-center justify-content-between" role="alert">
                <div>
                    <i class="fas fa-user-cog mr-2"></i>
                    <strong>ಉಲ್ಲೇಖಿತ ಕೋಡ್/Referral Code :</strong>
                    <span class="h4 mb-0 text-primary" style="font-weight:bold;">{{ $user->referral_code }}</span>
                </div>
            </div>

            <!-- Subscription Options -->
            @if(!$hasActivePlans)
                <!-- No plans available message -->
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <div>
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>ಯೋಜನೆಗಳು ಲಭ್ಯವಿಲ್ಲ/No Plans Available:</strong> 
                        ನಿರ್ವಾಹಕರು ಇನ್ನೂ ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳನ್ನು ಅಪ್ಲೋಡ್ ಮಾಡಿಲ್ಲ. ದಯವಿಟ್ಟು ಸ್ವಲ್ಪ ಸಮಯದ ನಂತರ ಮತ್ತೆ ಪ್ರಯತ್ನಿಸಿ.
                    </div>
                </div>
            @elseif($showSubscribeButton)
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h5 class="card-title">Get Access to Papers</h5>
                        <p class="card-text">Choose your subscription and get access to papers and study materials.</p>
                        <a href="{{ route('subscription.options') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-credit-card" style="margin-right: 0.3rem;"></i>ಚಂದಾದಾರಿಕೆಯನ್ನು ಆರಿಸಿ/ Choose Subscription
                        </a>
                    </div>
                </div>
            @elseif($hasNewPlans)
                <div class="alert alert-info d-flex align-items-center justify-content-between" role="alert">
                    <div>
                        <i class="fas fa-bell me-2"></i>
                        ಹೊಸ ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳು ಲಭ್ಯವಿದೆ. ಅನ್ವೇಷಿಸಲು ಮತ್ತು ಚಂದಾದಾರರಾಗಲು ಕ್ಲಿಕ್ ಮಾಡಿ.
                    </div>
                    <a href="{{ route('subscription.options') }}" class="btn btn-style btn-primary btn-sm">
                        <i class="fa fa-arrow-right me-1"></i> ಚಂದಾದಾರಿಕೆಯನ್ನು ಆರಿಸಿ / Choose Subscription
                    </a>
                </div>
            @endif

            <!-- Active Subscriptions -->
            @if($activeSubscriptions->isNotEmpty())
                @foreach($activeSubscriptions as $userSubscription)
                    <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                        <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-newspaper mr-2"></i>
                                <h5 class="mb-0">{{ $userSubscription->subscription->name }}</h5>
                                <span class="badge bg-success text-dark ml-auto">
                                    Valid: {{ $userSubscription->start_date->format('M d, Y') }} - {{ $userSubscription->end_date->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-center py-3">
                                
                                <p class="text-muted mb-0">
                                    @if($userSubscription->refer_type === 'online')
                                        @if($activeSubscriptions->where('refer_type', 'online')->isNotEmpty())
                
                                        <div class="card-body text-center">
                                            <p class="card-text text-muted">ನಿಮ್ಮ ಡಿಜಿಟಲ್ ಪತ್ರಿಕೆಗಳನ್ನು ನೋಡಿ./Access your digital papers.</p>
                                            <a href="{{ route('papers.index') }}" class="btn btn-success btn-lg">
                                                <i class="fas fa-file-pdf"></i> ಎಲ್ಲಾ ಪೇಪರ್ಗಳನ್ನು ವೀಕ್ಷಿಸಿ/View All Papers
                                            </a>
                                        </div>
               
                                        @endif

                                    @else
                                        <h5><i class="fas fa-file-pdf"></i> ನಿಮ್ಮ ವಿಳಾಸಕ್ಕೆ ತಲುಪಿಸಲಾಗುವುದು./Physical delivery to your address.</h5>
                                        
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

            <!-- Read Papers Section for Online Subscribers -->
            
            <!-- Competitions Section -->
            @if(!$canUpload)
            <!-- <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-trophy mr-2"></i>ಪಾಕ್ಷಿಕ ಪ್ರಬಂಧ ಸ್ಪರ್ಧೆ/Fortnight Essay Competition</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text text-muted">ಅತ್ಯಾಕರ್ಷಕ ಸ್ಪರ್ಧೆಗಳಲ್ಲಿ ಸೇರಿ ಮತ್ತು ನಿಮ್ಮ ಪ್ರತಿಭೆಯನ್ನು ಪ್ರದರ್ಶಿಸಿ!</p> 
                   
                        <div class="alert alert-danger d-inline-block text-left" role="alert">
                            <i class="fas fa-times-circle"></i>
                            <strong class="ms-1">ಚಂದಾದಾರಿಕೆ ಅಗತ್ಯ/Subscription Required</strong>
                            <div class="mt-1">You need an active subscription to submit entries to competitions. You can still browse competitions.</div>
                            <div class="mt-2">
                                <a href="{{ route('subscription.options') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-credit-card"></i> Choose Subscription
                                </a>
                            </div>
                        </div>
                    
                    
                </div>
            </div> -->
            @else
            <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-trophy mr-2"></i>ಪಾಕ್ಷಿಕ ಪ್ರಬಂಧ ಸ್ಪರ್ಧೆ/Fortnight Essay Competition</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text text-muted">ಅತ್ಯಾಕರ್ಷಕ ಸ್ಪರ್ಧೆಗಳಲ್ಲಿ ಸೇರಿ ಮತ್ತು ನಿಮ್ಮ ಪ್ರತಿಭೆಯನ್ನು ಪ್ರದರ್ಶಿಸಿ!</p>
                    <div class="d-flex justify-content-center" style="gap:12px;">
                        <a href="{{ route('competitions.index') }}" class="btn btn-warning">
                            <i class="fas fa-list"></i> ಸ್ಪರ್ಧೆಗಳನ್ನು ನೋಡಿ/Browse Competitions
                        </a>
                        <a href="{{ route('competitions.my-submissions') }}" class="btn btn-info">
                            <i class="fas fa-file-alt" style="margin-right: 0.3rem;"></i>ಸಲ್ಲಿಕೆಗಳು/My Submissions
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Article Upload Section -->
            @if(!$canUpload)
            <!-- <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-file-upload mr-2"></i>ನಿಮ್ಮ ಲೇಖನಗಳನ್ನು ಅಪ್ಲೋಡ್ ಮಾಡಿ/Upload Your Articles</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text text-muted">ನಿಮ್ಮ ಲೇಖನಗಳು, ಸಂಶೋಧನಾ ಪ್ರಬಂಧಗಳು ಅಥವಾ ಅಧ್ಯಯನ ಸಾಮಗ್ರಿಗಳನ್ನು ಸಮುದಾಯದೊಂದಿಗೆ ಹಂಚಿಕೊಳ್ಳಿ.</p>
                    
                        <div class="alert alert-danger d-inline-block text-left" role="alert">
                            <i class="fas fa-times-circle"></i>
                            <strong class="ms-1">ಚಂದಾದಾರಿಕೆ ಅಗತ್ಯ/Subscription Required</strong>
                            <div class="mt-1">You need an active subscription to upload an article.</div>
                            <div class="mt-2">
                                <a href="{{ route('subscription.options') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-credit-card"></i> Choose Subscription
                                </a>
                            </div>
                        </div>
                    
                    <div class="d-flex justify-content-center" style="gap:12px;">
                        <a href="{{ route('student.article.upload') }}" class="btn btn-success {{ !$canUpload ? 'disabled' : '' }}" @if(!$canUpload) tabindex="-1" aria-disabled="true" @endif>
                            <i class="fas fa-upload"></i> ಲೇಖನವನ್ನು ಅಪ್ಲೋಡ್ ಮಾಡಿ/Upload Article
                        </a>
                        <a href="{{ route('student.article.upload') }}#my-articles" class="btn btn-outline-primary">
                            <i class="fas fa-folder-open"></i> ನನ್ನ ಲೇಖನಗಳು./My Articles
                        </a>
                    </div>

                </div>
            </div> -->
            @else
            <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-file-upload mr-2"></i>ಅಪ್ಲೋಡ್/Upload Articles</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text text-muted">ನಿಮ್ಮ ಲೇಖನಗಳು, ಸಂಶೋಧನಾ ಪ್ರಬಂಧಗಳು ಅಥವಾ ಅಧ್ಯಯನ ಸಾಮಗ್ರಿಗಳನ್ನು ಸಮುದಾಯದೊಂದಿಗೆ ಹಂಚಿಕೊಳ್ಳಿ.</p>
                    <div class="d-flex justify-content-center" style="gap:12px;">
                        <a href="{{ route('student.article.upload') }}" class="btn btn-success {{ !$canUpload ? 'disabled' : '' }}" @if(!$canUpload) tabindex="-1" aria-disabled="true" @endif>
                            <i class="fas fa-upload"></i> ಅಪ್ಲೋಡ್/Upload Article
                        </a>
                        <a href="{{ route('student.article.my-articles') }}" class="btn btn-outline-primary">
                            <i class="fas fa-folder-open"></i> ನನ್ನ ಲೇಖನಗಳು/My Articles
                        </a>
                    </div>

                </div>
            </div>
            @endif


            <div class="card mb-4 shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <h5 class="mb-0"><i class="fas fa-user mr-2"></i>ಇತರರ ನೋಂದಣಿ/Register for Others</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text text-muted">ಇತರ ಬಳಕೆದಾರರನ್ನು ನೋಂದಾಯಿಸಿ ಮತ್ತು ಕೆಲವು ಕೊಡುಗೆಗಳನ್ನು ಪಡೆಯಿರಿ!!</p>
                    <div class="d-flex justify-content-center" style="gap:12px;">
                        <a href="{{ route('register.others.form') }}" class="btn btn-outline-primary">
                                <i class="fas fa-user"></i> ಇತರರನ್ನು ನೋಂದಾಯಿಸಿ/ Register Others
                            </a>
                        <a href="{{ route('register.others.my-referrals') }}" class="btn btn-info">
                            <i class="fas fa-file-alt"></i> ನನ್ನ ಉಲ್ಲೇಖಗಳು/ My Referrals
                        </a>
                    </div>
                </div>
            </div> 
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
