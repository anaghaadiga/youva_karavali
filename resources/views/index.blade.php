@extends('layouts.app')

@section('content')
  <!-- About Us -->
  <section id="about" class="py-5 about-section">
    <div class="container py-md-4 py-2">
      <div class="row align-items-center g-4">
        <div class="col-lg-12 text-center">
          <h3 class="fw-bold mb-3 section-title">ಪತ್ರಿಕೆ ಕುರಿತು</h3>
          <p class="text-muted mb-2">ವಿದ್ಯಾರ್ಥಿಗಳಲ್ಲಿರುವ ಬರವಣಿಗೆಯ ಕಲೆಯನ್ನು ಸಾರ್ವಜನಿಕರಿಗೆ ತಲುಪಿಸುವ ವೇದಿಕೆ. ತಂತ್ರಜ್ಞಾನ ಎಷ್ಟೇ ಮುಂದುವರಿದರು, ಒಬ್ಬ ವ್ಯಕ್ತಿಗೆ ತನ್ನ ಮನಸ್ಸಿನ ಭಾವನೆಗಳನ್ನು ಯಾವುದೇ ಮುಚ್ಚುಮರೆಯಿಲ್ಲದೇ ಹೊರಹಾಕಲು ಇರುವ ಪ್ರಮುಖ ಸಾಧನವೆಂದರೆ ಬರವಣಿಗೆ.</p>
          <p class="text-muted">ಶಾಲಾ-ಕಾಲೇಜಿನಲ್ಲಿ ಶಿಕ್ಷಣ ಪಡೆಯುತ್ತಿರುವ ವಿದ್ಯಾರ್ಥಿಗಳಲ್ಲಿ ಹಲವರಿಗೆ ಕಥೆ, ಕವನ, ಲೇಖನಗಳನ್ನು ಬರೆಯುವ ಹವ್ಯಾಸವಿರುತ್ತದೆ. ಆದರೆ ಕೆಲವರಿಗೆ ತಮ್ಮ ಲೇಖನಗಳನ್ನು ಪ್ರಕಟಿಸಲು ಸರಿಯಾದ ವೇದಿಕೆ ಸಿಗುವುದಿಲ್ಲ. ವಿದ್ಯಾರ್ಥಿ ದೆಸೆಯಲ್ಲಿಯೇ ತಮ್ಮ ಬರವಣಿಗೆಗೆ ಉತ್ತಮ ಅವಕಾಶ ಸಿಕ್ಕರೆ ಮುಂದಿನ ದಿನಗಳಲ್ಲಿ ಅದುವೇ ಕೆಲವರಿಗೆ ಜೀವನ ಕಟ್ಟಿಕೊಡಬಹುದು ಎನ್ನುವುದು ನಮ್ಮ ಅನಿಸಿಕೆ. </p>
          <a href="{{ url('/about') }}" class="btn btn-primary mt-2">ಹೆಚ್ಚು ಓದಿ/Read More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section class="py-5">
    <div class="container">
      @php
        $hasActiveSubscription = false;
        if (auth()->check()) {
            $hasActiveSubscription = \App\Models\UserSubscription::where('user_id', auth()->id())
                ->where('status', 'active')
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->exists();
        }
        // Check if admin has uploaded any active plans per type (within date range)
        $today = now()->startOfDay();
        $hasActiveOfflinePlan = \App\Models\MasterSubscription::where('status', 'Active')
            ->where('type', 'offline')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->exists();
        $hasActiveOnlinePlan = \App\Models\MasterSubscription::where('status', 'Active')
            ->where('type', 'online')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->exists();
      @endphp
      <!-- Offline Paper -->
      <div class="card service-card">
        <div class="card-body text-center">
          <h4 class="fw-bold mb-3">ನೇರ ಪತ್ರಿಕೆ/Direct Paper</h4>
          @if(!$hasActiveOfflinePlan)
            <div class="text-warning mb-2"> ಯೋಜನೆಗಳು ಲಭ್ಯವಿಲ್ಲ/No Offline Plans Available</div>
            <!-- <a href="#" class="btn btn-primary disabled" tabindex="-1" aria-disabled="true">ಚಂದಾದಾರಿಕೆ/Subscribe</a> -->
          @else
            <a href="{{ $hasActiveSubscription ? '#' : url('/register?type=offline') }}" class="btn btn-primary {{ $hasActiveSubscription ? 'disabled' : '' }}" @if($hasActiveSubscription) tabindex="-1" aria-disabled="true" @endif>
              {{ $hasActiveSubscription ? 'Already Subscribed' : 'ಚಂದಾದಾರಿಕೆ/Subscribe' }}
            </a>
          @endif
        </div>
      </div>

      <!-- Online Paper -->
      <div class="card service-card">
        <div class="card-body text-center">
          <h4 class="fw-bold mb-3">ಇ-ಪತ್ರಿಕೆ/E-Paper</h4>
          @if(!$hasActiveOnlinePlan)
            <div class="text-warning mb-2"> ಯೋಜನೆಗಳು ಲಭ್ಯವಿಲ್ಲ/No Online Plans Available</div>
            <!-- <a href="#" class="btn btn-success disabled" tabindex="-1" aria-disabled="true">ಚಂದಾದಾರಿಕೆ/Subscribe</a> -->
          @else
            <a href="{{ $hasActiveSubscription ? '#' : url('/register?type=online') }}" class="btn btn-success {{ $hasActiveSubscription ? 'disabled' : '' }}" @if($hasActiveSubscription) tabindex="-1" aria-disabled="true" @endif>
              {{ $hasActiveSubscription ? 'Already Subscribed' : 'ಚಂದಾದಾರಿಕೆ/Subscribe' }}
            </a>
          @endif
        </div>
      </div>

      <!-- Article Uploads -->
      <div class="card service-card">
        <div class="card-body text-center">
          <h4 class="fw-bold mb-3">ಸ್ವಂತ ಲೇಖನಗಳು/Own Article</h4>
          <p class="text-muted mb-3">
ಪ್ರತಿಯೊಬ್ಬರಿಗೂ ಹೇಳಲು ಏನೋ ಒಂದು ಕಾಲ್ಪನಿಕ ಕಥೆ, ಹಂಚಿಕೊಳ್ಳಲು ಅನುಭವ, ಪ್ರದರ್ಶಿಸಲು ಪ್ರತಿಭೆ ಅಥವಾ ಕಂಡ ಕನಸಿರಬಹುದು. ನಿಮ್ಮ ಮನಮುಟ್ಟುವ ಕವನ-ಕವಿತೆಗಳು, ಸೃಜನಶೀಲ ಕಥೆ-ಕಾವ್ಯಗಳು, ಚಿಂತನಶೀಲ ಪ್ರಬಂಧ-ಲೇಖನಗಳನ್ನು ಮುಕ್ತವಾಗಿ, ಉಚಿತವಾಗಿ ಪ್ರದರ್ಶಿಸಲು ವೇದಿಕೆ ಕಲ್ಪಿಸಿದ್ದೇವೆ. ವಯಸ್ಸಿನ ಮಿತಿ ಇಲ್ಲ ಆದರೆ ಪಾಕ್ಷಿಕ ಪತ್ರಿಕಾ ಚಂದಾದಾರರು ಹಾಗು ನೋಂದಣಿ ಮಾಡಿಕೊಂಡ ವಿದ್ಯಾರ್ಥಿಗಳಿಗೆ ಮಾತ್ರ ಅವಕಾಶವಿರುತ್ತದೆ.</p>
          <div class="d-flex justify-content-center gap-2">
            @if(auth()->check())
              <a href="{{ route('student.article.upload') }}" class="btn btn-outline-primary">ಅಪ್ಲೋಡ್/Upload</a>
            @else
              <a href="{{ url('/login') }}" class="btn btn-outline-primary">ಅಪ್ಲೋಡ್/Upload</a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Competitions -->
  <section class="py-5 competition-section" id="competitions">
    <div class="container">
      <div class="text-center mb-4">
        <h4 class="fw-bold section-title">ಪಾಕ್ಷಿಕ ಪ್ರಬಂಧ ಸ್ಪರ್ಧೆ/Fortnight Essay Competition
</h4>
      </div>

      @php
        $competitions = \App\Models\Competition::where('status', 'Active')
          ->where('start_date', '<=', now())
          ->where('end_date', '>=', now())
          ->orderBy('created_at', 'desc')
          ->limit(3)
          ->get();
      @endphp

      @if($competitions->count() > 0)
        <div class="row">
          @foreach($competitions as $competition)
            <div class="col-12 col-md-4 mb-4">
              <div class="card competition-card h-100">
                <div class="card-body text-center">
                  <h5 class="fw-bold mb-2">{{ $competition->title }}</h5>
                  <p class="text-muted mb-3">Ends: {{ $competition->end_date->format('M d, Y') }}</p>
                  <a href="{{ route('login') }}" class="btn btn-primary">ಲಾಗಿನ್/Login</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        <!-- <div class="text-center mt-4">
          <a href="{{ route('competitions.index') }}" class="btn btn-outline-primary">ಎಲ್ಲಾ ಸ್ಪರ್ಧೆಗಳನ್ನು ವೀಕ್ಷಿಸಿ/View All Competitions</a>
        </div> -->
      @else
        <div class="text-center text-muted py-5">No active competitions right now. Check back soon!</div>
      @endif
    </div>
  </section>
@endsection


<style>
  /* About Section Gradient */
  .about-section {
    background: linear-gradient(135deg, #f8f9fa, #e3f2fd);
    position: relative;
    overflow: hidden;
  }

  .about-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(0, 123, 255, 0.05) 0%, transparent 70%);
    pointer-events: none;
  }

  /* Competition Section Gradient */
  .competition-section {
    background: linear-gradient(135deg, #f9f9f9, #f3e5f5);
    position: relative;
    overflow: hidden;
  }

  .competition-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(111, 66, 193, 0.05) 0%, transparent 70%);
    pointer-events: none;
  }

  /* Section Titles */
  .section-title {
    position: relative;
    display: inline-block;
    margin-bottom: 1rem;
    color: #2c3e50;
    font-size: 2rem;
    font-weight: 700;
  }

  .section-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background-color: #007bff;
    border-radius: 2px;
  }

  /* Service Cards */
  .service-card {
    background: linear-gradient(135deg, #ffffff, #e3f2fd) !important;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 123, 255, 0.15);
    margin-bottom: 2rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
  }

  .service-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #007bff, #28a745, #17a2b8);
    border-radius: 16px 16px 0 0;
  }

  .service-card::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(0, 123, 255, 0.08) 0%, transparent 70%);
    pointer-events: none;
    transition: all 0.4s ease;
  }

  .service-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 123, 255, 0.25);
    border-color: rgba(0, 123, 255, 0.3);
  }

  .service-card:hover::after {
    transform: scale(1.2);
    opacity: 0.6;
  }

  /* Competition Cards */
  .competition-card {
    background: linear-gradient(135deg, #ffffff, #f3e5f5) !important;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(111, 66, 193, 0.15);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
  }

  .competition-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #6f42c1, #e83e8c, #fd7e14);
    border-radius: 16px 16px 0 0;
  }

  .competition-card::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(111, 66, 193, 0.08) 0%, transparent 70%);
    pointer-events: none;
    transition: all 0.4s ease;
  }

  .competition-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(111, 66, 193, 0.25);
    border-color: rgba(111, 66, 193, 0.3);
  }

  .competition-card:hover::after {
    transform: scale(1.2);
    opacity: 0.6;
  }

  /* Buttons with Gradient */
  .btn {
    border-radius: 12px;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 0.8px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }

  .btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
  }

  .btn:hover::before {
    left: 100%;
  }

  .btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
    border: none !important;
    color: #fff !important;
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
  }

  .btn-primary:hover {
    background: linear-gradient(135deg, #0056b3, #004085) !important;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 123, 255, 0.4);
  }

  .btn-success {
    background: linear-gradient(135deg, #28a745, #1e7e34) !important;
    border: none !important;
    color: #fff !important;
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
  }

  .btn-success:hover {
    background: linear-gradient(135deg, #1e7e34, #155724) !important;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
  }

  .btn-outline-primary {
    color: #007bff;
    border: 2px solid #007bff;
    background-color: transparent;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.1);
  }

  .btn-outline-primary:hover {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
    color: #fff !important;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
  }

  /* Typography Enhancements */
  .service-card h4 {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, #2c3e50, #007bff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .competition-card h5 {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.25rem;
    margin-bottom: 0.75rem;
    background: linear-gradient(135deg, #2c3e50, #6f42c1);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .service-card p, .competition-card p {
    color: #5a6c7d;
    line-height: 1.6;
    font-size: 1rem;
  }

  /* Card Content Positioning */
  .service-card .card-body, .competition-card .card-body {
    position: relative;
    z-index: 2;
  }

  /* Loading Animations */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideInLeft {
    from {
      opacity: 0;
      transform: translateX(-30px);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes slideInRight {
    from {
      opacity: 0;
      transform: translateX(30px);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  .service-card:nth-child(1) {
    animation: slideInLeft 0.8s ease-out;
  }

  .service-card:nth-child(2) {
    animation: fadeInUp 0.8s ease-out 0.2s both;
  }

  .service-card:nth-child(3) {
    animation: slideInRight 0.8s ease-out 0.4s both;
  }

  .competition-card {
    animation: fadeInUp 0.8s ease-out;
  }

  /* Responsive Adjustments */
  @media (max-width: 768px) {
    .section-title {
      font-size: 1.5rem;
    }
    .service-card, .competition-card {
      margin-bottom: 1rem;
    }
    .btn {
      padding: 0.6rem 1.2rem;
      font-size: 0.8rem;
    }
  }

  @media (max-width: 576px) {
    .service-card, .competition-card {
      border-radius: 12px;
    }
    .btn {
      padding: 0.5rem 1rem;
      font-size: 0.75rem;
    }
  }
</style>

