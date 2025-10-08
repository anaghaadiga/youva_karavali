<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $paper->month_name }} {{ $paper->year }} - PDF Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .pdf-container { height: 100vh; display: flex; flex-direction: column; }
        .pdf-header { background: white; border-bottom: 1px solid #dee2e6; padding: 1rem; }
        .pdf-viewer { flex: 1; margin: 1rem; border-radius: 8px; overflow: hidden; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .pdf-iframe { width: 100%; height: 100%; border: none; }
    </style>
</head>
<body>
    <div class="pdf-container">
        <div class="pdf-header d-flex justify-content-between align-items-center">
            <div>
                <h4><i class="fas fa-file-pdf"></i> {{ $paper->month_name }} {{ $paper->year }}</h4>
                <p><i class="fas fa-newspaper"></i> Monthly Paper</p>
            </div>
            <a href="{{ route('papers.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back to Papers</a>
        </div>

        <div class="pdf-viewer">
            <iframe class="pdf-iframe" src="{{ $directUrl }}#toolbar=0&navpanes=0&scrollbar=1&view=FitH"></iframe>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
