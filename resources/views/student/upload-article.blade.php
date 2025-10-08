@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#4f46e5,#0ea5e9); color:#fff;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                    
                        <h4 class="mb-2 mb-md-0">
                            <i class="fa fa-file-text-o me-2"></i> ಅಪ್ಲೋಡ್ / Upload Article
                        </h4>
                        
                        <div class="d-flex flex-wrap gap-2" style="gap:12px;">
                            <a href="{{ route('student.article.my-articles') }}" class="btn btn-success">
                                <i class="fas fa-folder-open me-1"></i> ನನ್ನ ಲೇಖನಗಳು / My Articles
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-warning">
                                <i class="fas fa-arrow-left me-1"></i> Dashboard
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(!$canUpload)
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <div>
                                    <strong>ಚಂದಾದಾರಿಕೆ ಅಗತ್ಯ/Subscription Required</strong>
                                    <p class="mb-0 mt-1">ನೀವು ಲೇಖನಗಳನ್ನು ಅಪ್ಲೋಡ್ ಮಾಡಲು ಚಂದಾದಾರಿಕೆ ಖರೀದಿಸಬೇಕು. ದಯವಿಟ್ಟು ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳನ್ನು ಪರಿಶೀಲಿಸಿ./You need to purchase a subscription to upload articles. Please check subscription plans.</p>
                                    <div class="mt-2">
                                        <a href="{{ route('subscription.options') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-credit-card"></i> ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳು/Subscription Plans
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($canUpload)
                    <form method="POST" action="{{ route('student.article.upload') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <label for="title" class="col-md-4 col-form-label text-md-end">ಲೇಖನದ ಶೀರ್ಷಿಕೆ/Article Title <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                <input id="title" type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       name="title" value="{{ old('title') }}" required autofocus>
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="description" class="col-md-4 col-form-label text-md-end">ವಿವರಣೆ/Description</label>
                            <div class="col-md-6">
                                <textarea id="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          name="description" rows="4" 
                                          placeholder="Brief description of your article...">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="article_file" class="col-md-4 col-form-label text-md-end">ಫೈಲ್/Article File <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                <input id="article_file" type="file" 
                                       class="form-control @error('article_file') is-invalid @enderror" 
                                       name="article_file" required
                                       accept=".pdf,.jpg,.jpeg,.png">
                                <small class="form-text text-muted">
                                    Supported formats: PDF, JPG, PNG (Max size: 10MB)
                                </small>
                                @error('article_file')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <h5 class="mb-3">ಸಮೃದ್ಧ ಲೇಖನ ವಿಭಾಗ(ಕಥೆ, ಕವನ, ಪದ್ಯ, ಇತರ ಲೇಖನಗಳು..) ಷರತ್ತುಗಳು:</h5>
                        <div class="alert alert-info">
                            
                            <ul class="mb-2">
                                <li><strong>*</strong>ಲೇಖನಗಳು ಕೈಬರವಣಿಗೆ ಅಥವಾ ಟೈಪಿಂಗ್ನಲ್ಲಿದ್ದರೂ ಪರವಾಗಿಲ್ಲ ಆದರೆ ಎ4 ಹಾಳೆಯ 4ಪುಟಗಳನ್ನು ಮೀರಬಾರದು.</li>
                                <li><strong>*</strong> ಪ್ರಬಂಧವನ್ನು ಮೊಬೈಲಲ್ಲಿ ಫೋಟೋ ತೆಗೆದು ಅಥವಾ ಸ್ಕ್ಯಾನ್ ಮಾಡಿ ಅಥವಾ ಪಿಡಿಎಫ್ ಮಾದರಿಯಲ್ಲೂ ಕಳುಹಿಸಬಹುದು.</li>
                                <li><strong>*</strong>ಪ್ರಬಂಧ ಚಿಕ್ಕದಾಗಿದ್ದರೂ ಪರವಾಗಿಲ್ಲ, ಚೊಕ್ಕವಾಗಿದ್ದು ಓದುವಂತಿರಬೇಕು.</li>
                                
                                <li><strong>*</strong> ಷರತ್ತುಗಳು ಅನ್ವಯಿಸುತ್ತವೆ.</li> 
                            </ul>          
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12 d-flex flex-wrap justify-content-center align-items-center gap-2" style="gap:12px;">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-1"></i> ಅಪ್ಲೋಡ್/Upload
                                </button>
                            </div>
                        </div>

                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
