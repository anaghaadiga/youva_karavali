@extends('layouts.app')

@section('title', 'Login / Register')

@section('content')
<section class="login section">
    <div class="container py-5">
        <div class="row justify-content-center g-4">
            <div class="col-lg-6 col-md-12">
                <div class="card shadow-sm border-0 overflow-hidden h-100">
                    <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                        <div class="d-flex align-items-center">
                            <span class="fa fa-user-circle mr-3"></span>
                            <h4 class="mb-0">ಸ್ವಾಗತ/Welcome Back</h4>
                        </div>
                        <p class="mb-0 mt-2" style="color:#fff;">ಮುಂದುವರೆಯಲು ಲಾಗಿನ್ ಮಾಡಿ</p>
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
                                <label for="login-phone" class="form-label">ದೂರವಾಣಿ ಸಂಖ್ಯೆ/Phone Number</label>
                                <input id="login-phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter your phone number" required autocomplete="tel" autofocus>
                                @error('phone')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="login-password" class="form-label">ಪಾಸ್ವರ್ಡ್/Password</label>
                                <input id="login-password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" required autocomplete="current-password">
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
                                <span class="fa fa-sign-in mr-2"></span>ಲಾಗಿನ್/Login
                                <span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                            </button>
                            <!-- <p class="outer-link mt-3">Don't have an account? <a href="{{ route('register') }}">Register here</a></p> -->
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="card shadow-sm border-0 overflow-hidden h-100">
                    <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                        <div class="d-flex align-items-center">
                            <span class="fa fa-user-plus mr-3"></span>
                            <h4 class="mb-0">ಖಾತೆಯನ್ನು ರಚಿಸಿ/Create Account</h4>
                        </div>
                        <p class="mb-0 mt-2" style="color:#fff;">ಚಂದಾದಾರಿಕೆಗಳು ಮತ್ತು ಸ್ಪರ್ಧೆಗಳನ್ನು ಪ್ರವೇಶಿಸಲು ಸೇರಿ</p>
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
                                        <label for="reg-name" class="form-label">ಹೆಸರು/Full Name</label>
                                        <input id="reg-name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Your name" required autocomplete="name">
                                        @error('name')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="reg-phone" class="form-label">ದೂರವಾಣಿ ಸಂಖ್ಯೆ/Phone Number</label>
                                        <input id="reg-phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter phone number" required autocomplete="tel">
                                        @error('phone')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="reg-email" class="form-label">ಇಮೇಲ್/Email (Optional)</label>
                                        <input id="reg-email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" autocomplete="email">
                                        @error('email')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="reg-password" class="form-label">ಪಾಸ್ವರ್ಡ್/Password</label>
                                        <input id="reg-password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Create password" required autocomplete="new-password">
                                        @error('password')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="reg-password-confirm" class="form-label">ಪಾಸ್ವರ್ಡ್ ಅನ್ನು ದೃಢೀಕರಿಸಿ/Confirm Password</label>
                                        <input id="reg-password-confirm" type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required autocomplete="new-password">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="role" class="form-label">{{ __('ನಿಮ್ಮ ಪಾತ್ರವನ್ನು ಆಯ್ಕೆಮಾಡಿ/Select Your Role') }}</label>
                                
                                    <select id="role" class="form-control @error('role') is-invalid @enderror" name="role" required>
                                        <option value="">Select Role</option>
                                        <option value="below_puc" {{ old('role') == 'below_puc' ? 'selected' : '' }}>ಪದವಿಪೂರ್ವ ತನಕ/Below PUC</option>
                                        <option value="above_puc" {{ old('role') == 'above_puc' ? 'selected' : '' }}>ಪದವಿ/ಇತರ/Above PUC</option>
                                        <option value="subscriber" {{ old('role') == 'subscriber' ? 'selected' : '' }}>Others</option>
                                    </select>
                                    @error('role')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3" id="class-field" style="display: none;">
                                        <label for="class" class=" form-label">{{ __('ತರಗತಿ/ Class') }}</label>
                                
                                    <input id="class" type="text" class="form-control @error('class') is-invalid @enderror" name="class" value="{{ old('class') }}">
                                    @error('class')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                
                                        
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3" id="course-field" style="display: none;">
                                        <label for="course" class="form-label">{{ __('ಕೋರ್ಸ್/Course') }}</label>
                                
                                    <input id="course" type="text" class="form-control @error('course') is-invalid @enderror" name="course" value="{{ old('course') }}">
                                    @error('course')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                
                                        
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3" id="id-card-field" style="display: none;">
                                        <label for="id_card" class="form-label">{{ __('ಗುರುತಿನ ಚೀಟಿ/ID Card') }}</label>
                                
                                    <input id="id_card" type="file" class="form-control @error('id_card') is-invalid @enderror" name="id_card" accept="image/*,.pdf">
                                    @error('id_card')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                               
                                        
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="row mb-3">
                                <label for="role" class="col-md-4 col-form-label text-md-end">{{ __('ನಿಮ್ಮ ಪಾತ್ರವನ್ನು ಆಯ್ಕೆಮಾಡಿ/Select Your Role') }}</label>
                                <div class="col-md-6">
                                    <select id="role" class="form-control @error('role') is-invalid @enderror" name="role" required>
                                        <option value="">Select Role</option>
                                        <option value="below_puc" {{ old('role') == 'below_puc' ? 'selected' : '' }}>ಪದವಿಪೂರ್ವ ತನಕ/Below PUC</option>
                                        <option value="above_puc" {{ old('role') == 'above_puc' ? 'selected' : '' }}>ಪದವಿ/ಇತರ/Above PUC</option>
                                        <option value="subscriber" {{ old('role') == 'subscriber' ? 'selected' : '' }}>Others</option>
                                    </select>
                                    @error('role')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div> -->
                            <!-- <div class="row mb-3" id="class-field" style="display: none;">
                                <label for="class" class="col-md-4 col-form-label text-md-end">{{ __('ತರಗತಿ/ Class') }}</label>
                                <div class="col-md-6">
                                    <input id="class" type="text" class="form-control @error('class') is-invalid @enderror" name="class" value="{{ old('class') }}">
                                    @error('class')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div> -->
                            <!-- <div class="row mb-3" id="course-field" style="display: none;">
                                <label for="course" class="col-md-4 col-form-label text-md-end">{{ __('ಕೋರ್ಸ್/Course') }}</label>
                                <div class="col-md-6">
                                    <input id="course" type="text" class="form-control @error('course') is-invalid @enderror" name="course" value="{{ old('course') }}">
                                    @error('course')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div> -->
                            <!-- <div class="row mb-3" id="id-card-field" style="display: none;">
                                <label for="id_card" class="col-md-4 col-form-label text-md-end">{{ __('ಗುರುತಿನ ಚೀಟಿ/ID Card') }}</label>
                                <div class="col-md-6">
                                    <input id="id_card" type="file" class="form-control @error('id_card') is-invalid @enderror" name="id_card" accept="image/*,.pdf">
                                    @error('id_card')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div> -->
                            <button type="submit" class="btn btn-style btn-primary w-100 mt-2">
                                <span class="fa fa-user-plus mr-2"></span>ಖಾತೆಯನ್ನು ರಚಿಸಿ/Create Account
                                <span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
                            </button>
                            <!-- <p class="outer-link mt-3">Already have an account? <a href="{{ route('login') }}">Login here</a></p> -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    if (!roleSelect) return;
    const classField = document.getElementById('class-field');
    const courseField = document.getElementById('course-field');
    const idCardField = document.getElementById('id-card-field');

    function updateRoleFields() {
        const role = roleSelect.value;
        classField.style.display = 'none';
        courseField.style.display = 'none';
        idCardField.style.display = 'none';
        if (['below_puc','above_puc'].includes(role)) {
            classField.style.display = 'block';
            idCardField.style.display = 'block';
            if (role === 'above_puc') {
                courseField.style.display = 'block';
            }
        }
    }

    roleSelect.addEventListener('change', updateRoleFields);
    updateRoleFields();
});
</script>
@endsection


