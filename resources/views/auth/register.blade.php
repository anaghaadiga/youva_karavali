@extends('layouts.app')

@section('title', 'Register')

@section('content')
<section class="login section">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card shadow-sm border-0 overflow-hidden">
                    <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                        <div class="d-flex align-items-center">
                            <span class="fa fa-user-plus mr-3"></span>
                            <h4 class="mb-0">ಚಂದಾದಾರರಾಗಲು  ಖಾತೆ ತೆರೆಯಿರಿ/Create Account for Subscription</h4>
                        </div>
                        <!-- <p class="mb-0 mt-2" style="color:#fff;">Join to access subscriptions and competitions</p> -->
                    </div>
                    <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
						@csrf
                        @if(request('type'))
                            <input type="hidden" name="type" value="{{ request('type') }}" />
                        @endif
                        <div class="row">
							<div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">ಹೆಸರು/Full Name</label>
                                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Your name" required autocomplete="name" autofocus>
									@error('name')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
							<div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">ಮೊಬೈಲ್ ಸಂಖ್ಯೆ/Mobile No.</label>
                                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter mobile number" required autocomplete="tel">
									@error('phone')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
							<div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">ಇ-ಮೇಲ್/E-mail</label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" autocomplete="email">
									@error('email')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
							<div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">ಪಾಸ್ವರ್ಡ್/Password</label>
                                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Create password" required autocomplete="new-password">
									@error('password')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
							<div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password-confirm" class="form-label">ಪಾಸ್ವರ್ಡ್ ದೃಢೀಕರಿಸಿ/Confirm Password</label>
                                    <input id="password-confirm" type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required autocomplete="new-password">
								</div>
							</div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">{{ __('ವರ್ಗ/Category') }}</label>
                            
                                <select id="role" class="form-control @error('role') is-invalid @enderror" name="role" required>
                                    <option value="">Select Category</option>
                                    <option value="below_puc" {{ old('role') == 'below_puc' ? 'selected' : '' }}>ಪಿಯು ಹಾಗು ಪಿಯು ಮೊದಲು/PU & BELOW PU</option>
                                    <option value="above_puc" {{ old('role') == 'above_puc' ? 'selected' : '' }}>ಪದವಿ ಹಾಗು ಇತರ/Degree & Others</option>
                                    <option value="subscriber" {{ old('role') == 'subscriber' ? 'selected' : '' }}>ಸಾರ್ವಜನಿಕರು/Public</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3" id="class-field" style="display: none;">
                                    <label for="role" class="form-label">{{ __('ತರಗತಿ/Class') }}</label>
                                    <input id="class" type="text" class="form-control @error('class') is-invalid @enderror" name="class" value="{{ old('class') }}">

                                    @error('class')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3" id="course-field" style="display: none;" >
                                    <label for="role" class="form-label">{{ __('ಕೋರ್ಸ್/Course') }}</label>
                                    <input id="course" type="text" class="form-control @error('course') is-invalid @enderror" name="course" value="{{ old('course') }}">

                                    @error('course')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3" id="id-card-field" style="display: none;">
                                    <label for="role" class="form-label">{{ __('ಗುರುತಿನ ಚೀಟಿ/ID Card') }}</label>
                                    <input id="id_card" type="file" class="form-control @error('id_card') is-invalid @enderror" name="id_card" accept="image/*,.pdf">

                                    @error('id_card')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-style btn-primary w-100 mt-2">
                            <span class="fa fa-user-plus mr-2"></span>Submit
                            <span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                        </button>
                        <p class="outer-link mt-3">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
                    </form>
                    </div>
                </div>
			</div>
		</div>
	</div>
</section>

<script>
document.getElementById('role').addEventListener('change', function() {
    const role = this.value;
    // alert("role: " + role);
    const classField = document.getElementById('class-field');
    const courseField = document.getElementById('course-field');
    const idCardField = document.getElementById('id-card-field');
    
    // Hide all fields first
    classField.style.display = 'none';
    courseField.style.display = 'none';
    idCardField.style.display = 'none';
    
    // Show fields based on role
    if (['below_puc','above_puc'].includes(role)) {
        classField.style.display = 'block';
        idCardField.style.display = 'block';
        
        if (['above_puc'].includes(role)) {
            courseField.style.display = 'block';
        }
    }
});
</script>
@endsection
