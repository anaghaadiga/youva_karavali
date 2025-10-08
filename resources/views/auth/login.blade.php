@extends('layouts.app')

@section('title', 'Login')

@section('content')
<section class="login section">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-12">
                <div class="card shadow-sm border-0 overflow-hidden">
                    <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                        <div class="d-flex align-items-center">
                            <span class="fa fa-user-circle mr-3"></span>
                            <h4 class="mb-0">ಲಾಗಿನ್/Login</h4>
                        </div>
                        <!-- <p class="mb-0 mt-2" style="color:#fff;">Login to continue</p> -->
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('login') }}" class="default-form">
						@csrf
                        <div class="mb-3">
                            <label for="phone" class="form-label">ಮೊಬೈಲ್ ಸಂಖ್ಯೆ/Mobile No</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter your mobile number" required autocomplete="tel" autofocus>
							@error('phone')
								<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
							@enderror
						</div>
                        <div class="mb-3">
                            <label for="password" class="form-label">ಪಾಸ್ವರ್ಡ್/Password</label>
                            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" required autocomplete="current-password">
							@error('password')
								<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
							@enderror
						</div>
                        <!-- <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label for="remember" class="form-check-label">Remember me</label>
							</div>
							@if (Route::has('password.request'))
								<a class="lost-pass" href="{{ route('password.request') }}">Forgot password?</a>
							@endif
						</div> -->
                        <button type="submit" class="btn btn-style btn-primary w-100">
                            <span class="fa fa-sign-in mr-2"></span>Submit
                            <span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                        </button>
                        <p class="outer-link mt-3">Don't have an account? <a href="{{ route('register') }}">Register here</a>
                        </p>
                        </form>
                    </div>
                </div>
			</div>
		</div>
	</div>
</section>
@endsection
