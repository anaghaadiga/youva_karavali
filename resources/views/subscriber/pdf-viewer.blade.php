<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $paper->month_name }} {{ $paper->year }} - PDF Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .pdf-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .pdf-header {
            background: white;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .pdf-viewer {
            flex: 1;
            background: white;
            margin: 1rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .pdf-iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        .btn-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            z-index: 1000;
        }
        .paper-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .loading-spinner {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }
    </style>
</head>
<body>
    <div class="pdf-container">
        <!-- Header -->
        <div class="pdf-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="paper-info">
                            <h4 class="mb-1">
                                <i class="fas fa-file-pdf"></i> 
                                {{ $paper->month_name }} {{ $paper->year }}
                            </h4>
                            <p class="mb-0">
                                <i class="fas fa-newspaper"></i> Monthly Paper
                            </p>
                        </div>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('subscriber.dashboard') }}" class="btn btn-outline-light">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- PDF Viewer -->
        <div class="pdf-viewer">
            <div id="loading" class="loading-spinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading PDF...</span>
                </div>
            </div>
            <iframe 
                id="pdfFrame"
                class="pdf-iframe" 
                src="{{ $directUrl }}#toolbar=0&navpanes=0&scrollbar=1&view=FitH"
                onload="hideLoading()"
                onerror="showError()">
            </iframe>
        </div>
    </div>

    <!-- Error Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-warning"></i> 
                        PDF Loading Error
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Sorry, there was an error loading the PDF. This could be due to:</p>
                    <ul>
                        <li>Browser compatibility issues</li>
                        <li>PDF file corruption</li>
                        <li>Network connectivity problems</li>
                    </ul>
                    <p>Please try refreshing the page or contact support if the problem persists.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="location.reload()">Refresh Page</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function hideLoading() {
            document.getElementById('loading').style.display = 'none';
        }

        function showError() {
            document.getElementById('loading').style.display = 'none';
            const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            errorModal.show();
        }

        // Hide loading after 10 seconds regardless
        setTimeout(function() {
            hideLoading();
        }, 10000);

        // Prevent context menu & common download/print shortcuts
        document.addEventListener('contextmenu', function(e) { e.preventDefault(); });
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key.toLowerCase() === 's' || e.key.toLowerCase() === 'p')) {
                e.preventDefault();
            }
        });

        // Handle browser back button
        window.addEventListener('popstate', function(event) {
            window.location.href = "{{ route('subscriber.dashboard') }}";
        });

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.location.href = "{{ route('subscriber.dashboard') }}";
            }
        });
    </script>
</body>
</html>
