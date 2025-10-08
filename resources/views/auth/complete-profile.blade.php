@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Complete Your Profile') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('complete-profile.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <label for="role" class="col-md-4 col-form-label text-md-end">{{ __('Select Your Role') }}</label>

                            <div class="col-md-6">
                                <select id="role" class="form-control @error('role') is-invalid @enderror" name="role" required>
                                    <option value="">Select Role</option>
                                    <option value="below_puc" {{ old('role') == 'below_puc' ? 'selected' : '' }}>Below PUC</option>
                                    
                                    <option value="above_puc" {{ old('role') == 'above_puc' ? 'selected' : '' }}>Above PUC</option>
                                    <option value="subscriber" {{ old('role') == 'subscriber' ? 'selected' : '' }}>Others</option>
                                </select>

                                @error('role')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Class field (for Below PUC, PUC, Above PUC) -->
                        <div class="row mb-3" id="class-field" style="display: none;">
                            <label for="class" class="col-md-4 col-form-label text-md-end">{{ __('Class') }}</label>

                            <div class="col-md-6">
                                <input id="class" type="text" class="form-control @error('class') is-invalid @enderror" name="class" value="{{ old('class') }}">

                                @error('class')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Course field (for PUC, Above PUC) -->
                        <div class="row mb-3" id="course-field" style="display: none;">
                            <label for="course" class="col-md-4 col-form-label text-md-end">{{ __('Course') }}</label>

                            <div class="col-md-6">
                                <input id="course" type="text" class="form-control @error('course') is-invalid @enderror" name="course" value="{{ old('course') }}">

                                @error('course')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- ID Card field (for Below PUC, PUC, Above PUC) -->
                        <div class="row mb-3" id="id-card-field" style="display: none;">
                            <label for="id_card" class="col-md-4 col-form-label text-md-end">{{ __('ID Card') }}</label>

                            <div class="col-md-6">
                                <input id="id_card" type="file" class="form-control @error('id_card') is-invalid @enderror" name="id_card" accept="image/*,.pdf">

                                @error('id_card')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Complete Profile') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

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
