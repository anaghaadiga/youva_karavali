@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">
            <i class="fas fa-book-open me-2"></i> ಲಭ್ಯವಿರುವ ಪೇಪರ್ಸ್ / Available Papers
        </h2>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
    </div>

    @if($papers->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">ಯಾವುದೇ ಪೇಪರ್ಗಳು ಲಭ್ಯವಿಲ್ಲ / No papers available</h5>
        </div>
    @else
        <div class="row g-3">
            @foreach($papers as $paper)
                <div class="col-md-4">
                    <a href="{{ route('papers.show', $paper->id) }}" class="text-decoration-none">
                        <div class="card shadow-sm h-100 paper-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <h5 class="card-title mb-0">{{ $paper->month_name }} {{ $paper->year }}</h5>
                                </div>
                                <p class="card-text text-muted">
                                    <i class="fas fa-newspaper me-2"></i>Monthly Paper
                                </p>
                                <span class="btn btn-sm btn-primary mt-3">
                                    ಪೂರ್ಣ ಪೇಪರ್ ಓದಿ / Read Full Paper
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
.paper-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.paper-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.avatar {
    font-size: 1.2rem;
}
</style>
@endsection
