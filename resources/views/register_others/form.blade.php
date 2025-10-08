@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card shadow-sm border-0 overflow-hidden mb-4">
                <div class="px-4 py-4" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color: #fff;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-plus me-2" style="font-size: 1.25rem;margin-right:0.5rem ;"></i>
                            <h4 class="mb-0">ಇತರರ ನೋಂದಣಿ/Register Others</h4>
                        </div>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex">
                                <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
                                <div>
                                    <strong>Please fix the following errors:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <!-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> -->
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.others.process') }}">
                        @csrf

                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label">ಹೆಸರು/Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $existingUser->name ?? '') }}"  placeholder="Enter full name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ಇ-ಮೇಲ್/Email <small class="text-muted">(Optional)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@example.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label"> ಮೊ ನಂ./Phone <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="10-digit mobile number" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt me-2 text-primary" style="margin-right:0.4rem ;"></i>
                            <h5 class="mb-0">Address Details</h5>
                        </div>

                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label">ಮನೆ ನಂ./House Number <span class="text-danger">*</span></label>
                                <input type="text" name="house_number" class="form-control @error('house_number') is-invalid @enderror" value="{{ old('house_number') }}" placeholder="House / Door No." required>
                                @error('house_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ಊರು/Village <span class="text-danger">*</span></label>
                                <input type="text" name="place" class="form-control @error('place') is-invalid @enderror" value="{{ old('place') }}" placeholder="Area / Locality" required>
                                @error('place')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ರಸ್ತೆ/Road <span class="text-danger">*</span></label>
                                <input type="text" name="road" class="form-control @error('road') is-invalid @enderror" value="{{ old('road') }}" placeholder="Street / Road">
                                @error('road')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ಬ್ಲಾಕ್/Block <span class="text-danger">*</span></label>
                                <input type="text" name="block" class="form-control @error('block') is-invalid @enderror" value="{{ old('block') }}" placeholder="Block / Building">
                                @error('block')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ಗ್ರಾಮ/ನಗರಸಭೆ/ Village/Municipality <span class="text-danger">*</span></label>
                                <input type="text" name="village" class="form-control @error('village') is-invalid @enderror" value="{{ old('village') }}" placeholder="Village/Municipality" required>
                                @error('village')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ತಾಲ್ಲೂಕು/Taluk <span class="text-danger">*</span></label>
                                <input type="text" name="taluk" class="form-control @error('taluk') is-invalid @enderror" value="{{ old('taluk') }}" placeholder="Taluk" required>
                                @error('taluk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ಜಿಲ್ಲೆ/District <span class="text-danger">*</span></label>
                                <input type="text" name="district" class="form-control @error('district') is-invalid @enderror" value="{{ old('district') }}" placeholder="District" required>
                                @error('district')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">ರಾಜ್ಯ/State <span class="text-danger">*</span></label>
                                <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state') }}" placeholder="State" required>
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Pincode <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-mail-bulk"></i></span>
                                    <input type="text" name="pincode" class="form-control @error('pincode') is-invalid @enderror" value="{{ old('pincode') }}" placeholder="6-digit Pincode" required>
                                    @error('pincode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-user-check me-2" style="margin-right:0.3rem ;"></i> Register User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
