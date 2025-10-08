@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-user mr-2"></i>My Profile</h4>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- User Information Display -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Your Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Name</label>
                                    <p class="form-control-plaintext fw-bold">{{ $user->name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Email</label>
                                    <p class="form-control-plaintext fw-bold">{{ $user->email ?? 'Not provided' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Phone</label>
                                    <p class="form-control-plaintext fw-bold">{{ $user->phone }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Referral Code</label>
                                    <p class="form-control-plaintext fw-bold">
                                        <code class="bg-light px-2 py-1 rounded">{{ $user->referral_code }}</code>
                                    </p>
                                </div>
                                @if($userRole !== 'subscriber' && $userDetails)
                                    @if($userDetails->student_class)
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted">Class</label>
                                            <p class="form-control-plaintext fw-bold">{{ $userDetails->student_class }}</p>
                                        </div>
                                    @endif
                                    @if($userDetails->student_course && in_array($userRole, ['above_puc']))
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted">Course</label>
                                            <p class="form-control-plaintext fw-bold">{{ $userDetails->student_course }}</p>
                                        </div>
                                    @endif
                                    @if($userDetails->id_card)
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted">ID Card</label>
                                            <p class="form-control-plaintext fw-bold">
                                                <a href="{{ asset('storage/' . $userDetails->id_card) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye mr-1"></i>View ID Card
                                                </a>
                                            </p>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Update Information Form -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-edit mr-2"></i>Update Information</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               id="name" 
                                               name="name" 
                                               value="{{ old('name', $user->name) }}" 
                                               required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email', $user->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone_display" class="form-label">Phone</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="phone_display" 
                                               value="{{ $user->phone }}" 
                                               readonly>
                                        <small class="form-text text-muted">Phone number cannot be changed</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="referral_code_display" class="form-label">Referral Code</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="referral_code_display" 
                                               value="{{ $user->referral_code }}" 
                                               readonly>
                                        <small class="form-text text-muted">Referral code cannot be changed</small>
                                    </div>
                                </div>
                                
                                @if($userRole !== 'subscriber')
                                    <!-- Student Details Section -->
                                    <hr class="my-4">
                                    <h6 class="text-muted mb-3"><i class="fas fa-graduation-cap mr-2"></i>Student Details</h6>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="student_class" class="form-label">Class</label>
                                            <input type="text" 
                                                   class="form-control @error('student_class') is-invalid @enderror" 
                                                   id="student_class" 
                                                   name="student_class" 
                                                   value="{{ old('student_class', $userDetails->student_class ?? '') }}"
                                                   placeholder="e.g., 10th, 12th, 1st Year">
                                            @error('student_class')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        @if(in_array($userRole, ['puc', 'above_puc']))
                                            <div class="col-md-6 mb-3">
                                                <label for="student_course" class="form-label">Course</label>
                                                <input type="text" 
                                                       class="form-control @error('student_course') is-invalid @enderror" 
                                                       id="student_course" 
                                                       name="student_course" 
                                                       value="{{ old('student_course', $userDetails->student_course ?? '') }}"
                                                       placeholder="e.g., Science, Commerce, Arts">
                                                @error('student_course')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="id_card" class="form-label">ID Card</label>
                                            <input type="file" 
                                                   class="form-control @error('id_card') is-invalid @enderror" 
                                                   id="id_card" 
                                                   name="id_card" 
                                                   accept=".jpeg,.jpg,.png,.pdf">
                                            <small class="form-text text-muted">
                                                Upload your student ID card (JPEG, PNG, PDF - Max 2MB)
                                                @if($userDetails && $userDetails->id_card)
                                                    <br><strong>Current ID Card:</strong> 
                                                    <a href="{{ asset('storage/' . $userDetails->id_card) }}" target="_blank" class="text-primary">
                                                        <i class="fas fa-eye mr-1"></i>View Current ID Card
                                                    </a>
                                                @endif
                                            </small>
                                            @error('id_card')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i>Update Information
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password Form -->
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-key mr-2"></i>Change Password</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('profile.updatePassword') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                                        <input type="password" 
                                               class="form-control @error('current_password') is-invalid @enderror" 
                                               id="current_password" 
                                               name="current_password" 
                                               required>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="password" class="form-label">New Password <span class="text-danger">*</span></label>
                                        <input type="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               id="password" 
                                               name="password" 
                                               required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="password_confirmation" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                                        <input type="password" 
                                               class="form-control @error('password_confirmation') is-invalid @enderror" 
                                               id="password_confirmation" 
                                               name="password_confirmation" 
                                               required>
                                        @error('password_confirmation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-key mr-1"></i>Change Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
