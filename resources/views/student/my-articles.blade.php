@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-9">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="px-4 py-3" style="background: linear-gradient(120deg,#0ea5e9,#4f46e5); color:#fff;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                        <h4 class="mb-2 mb-md-0"><i class="fa fa-folder-open me-2"></i> ನನ್ನ ಲೇಖನಗಳು / My Articles</h4>
                        
                        <div class="d-flex flex-wrap gap-2" style="gap:12px;"> 
                            <a href="{{ route('student.article.upload') }}" class="btn btn-success btn-md">
                                <i class="fas fa-plus me-1"></i> ಅಪ್ಲೋಡ್ / Upload
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-warning btn-md">
                                <i class="fas fa-arrow-left me-1"></i> Dashboard
                            </a>
                        </div>
                    </div>

                </div>

                <div class="card-body p-4">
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

                    @if($myArticles->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ಶೀರ್ಷಿಕೆ/Title</th>
                                        <!-- <th>ಫೈಲ್ ಪ್ರಕಾರ/File Type</th> -->
                                        <th>ಅಪ್ಲೋಡ್ ದಿನಾಂಕ/Upload Date</th>
                                        <th>Status</th>
                                        <!-- <th>ಕ್ರಿಯೆಗಳು/Actions</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myArticles as $article)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $article->title }}</div>
                                                @if($article->description)
                                                    <small class="text-muted">{{ Str::limit($article->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <!-- <td>
                                                @if($article->isPdf())
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-file-pdf"></i> PDF
                                                    </span>
                                                @else
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-file-image"></i> Image
                                                    </span>
                                                @endif
                                            </td> -->
                                            <td>
                                                <div>{{ $article->uploaded_date->format('M d, Y') }}</div>
                                                <!-- <small class="text-muted">{{ $article->uploaded_date->format('h:i A') }}</small> -->
                                            </td>
                                            <td>
                                                <span class="badge bg-success text-white">
                                                    <i class="fas fa-check-circle"></i> ಅಪ್ಲೋಡ್ ಮಾಡಲಾಗಿದೆ/Uploaded
                                                </span>
                                            </td>
                                            <!-- <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('student.article.download', $article->id) }}" 
                                                       class="btn btn-outline-primary btn-sm" 
                                                       title="ಡೌನ್ಲೋಡ್ ಮಾಡಿ/Download">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-outline-info btn-sm" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#articleModal{{ $article->id }}"
                                                            title="ವಿವರಗಳನ್ನು ವೀಕ್ಷಿಸಿ/View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td> -->
                                        </tr>

                                        <!-- Article Details Modal -->
                                        
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination if needed -->
                        @if($myArticles->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $myArticles->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-file-upload fa-4x text-muted"></i>
                            </div>
                            <h5 class="text-muted mb-3">ಇನ್ನೂ ಯಾವುದೇ ಲೇಖನಗಳನ್ನು ಅಪ್ಲೋಡ್ ಮಾಡಲಾಗಿಲ್ಲ/No articles uploaded yet</h5>
                            <!-- <p class="text-muted mb-4">ನಿಮ್ಮ ಮೊದಲ ಲೇಖನವನ್ನು ಅಪ್ಲೋಡ್ ಮಾಡಲು ಕೆಳಗಿನ ಬಟನ್ ಕ್ಲಿಕ್ ಮಾಡಿ/Click the button below to upload your first article</p> -->
                            <a href="{{ route('student.article.upload') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus" style="margin-right: 0.3rem;"></i>ಅಪ್ಲೋಡ್/Upload
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Back to Dashboard -->
            <!-- <div class="text-center mt-4">
                
            </div> -->
        </div>
    </div>
</div>
@endsection
