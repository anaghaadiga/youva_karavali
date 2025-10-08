@extends('layouts.app')

@section('title', 'Submit Entry - ' . $competition->title)

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <div style="max-width: 600px; margin: 0 auto;">
        <!-- Back Button -->
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('competitions.show', $competition) }}" 
               style="display: inline-flex; align-items: center; color: #2563eb; text-decoration: none; transition: color 0.2s;"
               onmouseover="this.style.color='#1d4ed8'" 
               onmouseout="this.style.color='#2563eb'">
                <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Competition
            </a>
        </div>

        <!-- Competition Info -->
        <div style="background: white; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden; margin-bottom: 1.5rem;">
            <div style="padding: 1.5rem;">
                <h1 style="font-size: 1.5rem; font-weight: bold; color: #111827; margin-bottom: 0.5rem;">
                    ನಮೂದನ್ನು ಸಲ್ಲಿಸಿ/Submit Entry: {{ $competition->title }}
                </h1>
                <p style="color: #6b7280;">
                    {{ $competition->type }} Competition
                </p>
            </div>
        </div>

        <!-- Submission Form -->
        <div style="background: white; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden;">
            <div style="padding: 1.5rem;">
                <form action="{{ route('competitions.store-submission', $competition) }}" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @csrf

                    <!-- File Upload -->
                    <div>
                        <label for="submission_file" style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                           ಅಪ್ಲೋಡ್/ Upload
                        </label>
                        <div style="margin-top: 0.25rem; display: flex; justify-content: center; padding: 1.25rem 1.5rem; border: 2px dashed #d1d5db; border-radius: 0.5rem; transition: border-color 0.2s;"
                             onmouseover="this.style.borderColor='#9ca3af'" 
                             onmouseout="this.style.borderColor='#d1d5db'">
                            <div style="display: flex; flex-direction: column; gap: 0.25rem; text-align: center;">
                                <svg style="margin: 0 auto; height: 3rem; width: 3rem; color: #9ca3af;" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div style="display: flex; font-size: 0.875rem; color: #6b7280;">
                                    <label for="submission_file" style="position: relative; cursor: pointer; background: white; border-radius: 0.375rem; font-weight: 500; color: #2563eb; text-decoration: none;"
                                           onmouseover="this.style.color='#1d4ed8'" 
                                           onmouseout="this.style.color='#2563eb'">
                                        <span>Upload a file</span>
                                        <input id="submission_file" 
                                               name="submission_file" 
                                               type="file" 
                                               style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0;" 
                                               accept=".pdf,.jpg,.jpeg,.png"
                                               required>
                                    </label>
                                    <p style="padding-left: 0.25rem;">or drag and drop</p>
                                </div>
                                <p style="font-size: 0.75rem; color: #6b7280;">
                                    PDF, JPG, PNG up to 10MB
                                </p>
                            </div>
                        </div>
                        
                        @error('submission_file')
                            <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #dc2626;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- File Preview -->
                    <div id="file-preview" style="display: none;">
                        <div style="background: #f9fafb; border-radius: 0.5rem; padding: 1rem;">
                            <div style="display: flex; align-items: center;">
                                <svg style="width: 2rem; height: 2rem; color: #3b82f6; margin-right: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p id="file-name" style="font-size: 0.875rem; font-weight: 500; color: #111827;"></p>
                                    <p id="file-size" style="font-size: 0.875rem; color: #6b7280;"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Competition Rules -->
                    <div style="background: #dbeafe; border-radius: 0.5rem; padding: 1rem;">
                        <h3 style="font-size: 0.900rem; font-weight: bold; color: #1e40af; margin-bottom: 0.5rem;">ನಿಬಂಧನೆಗಳು/ Instructions:</h3>
                        <ul style="font-size: 0.875rem; color: #1d4ed8; display: flex; flex-direction: column; gap: 0.25rem;">
                            <li>• ಮೂರು ವಿಭಾಗಗಳಿಗೂ ಪ್ರತ್ಯೇಕವಾದ ಪ್ರಬಂಧ ವಿಷಯ ನೀಡಲಾಗುವುದು.</li>
                            <li>•  ಪ್ರತೀ ವಿಭಾಗದಲ್ಲೂ ಮೊದಲು ಅಪ್ಲೋಡ್ ಮಾಡಿದ 15 ಲೇಖನಗಳನ್ನು ಮಾತ್ರ ಸ್ವೀಕರಿಸಲಾಗುವುದು.</li>
                            <li>• ಒಮ್ಮೆ ಅಪ್ಲೋಡ್ ಮಾಡಿದ್ದನ್ನು ಮತ್ತೆ ತಿದ್ದುಪಡಿ ಮಾಡಲು ಅವಕಾಶವಿರುವುದಿಲ್ಲ.</li>
                            <li>• ತಮ್ಮ ಲೇಖನಗಳಿಗೆ ಪ್ರಬಂಧ ವಿಭಾಗದಲ್ಲಿ ಅಪ್ಲೋಡ್ ಮಾಡಲು ಅವಕಾಶ ಸಿಗದಿದ್ದಾಗ ಅದೇ ಲೇಖನವನ್ನು ಸಮೃದ್ಧ ಲೇಖನ ವಿಭಾಗದಲ್ಲಿ ಅಪ್ಲೋಡ್ ಮಾಡಬಹುದು.</li>
                            <li>• ಲೇಖನಗಳು ಕೈಬರವಣಿಗೆ ಅಥವಾ ಟೈಪಿಂಗ್ನಲ್ಲಿದ್ದರೂ ಪರವಾಗಿಲ್ಲ ಆದರೆ ಎ4 ಹಾಳೆಯ 4 ಪುಟಗಳನ್ನು ಮೀರಬಾರದು.</li>
                            <li>• ಪ್ರಬಂಧವನ್ನು ಮೊಬೈಲಲ್ಲಿ ಫೋಟೋ ತೆಗೆದು ಅಥವಾ ಪಿಡಿಎಫ್ ಮಾದರಿಯಲ್ಲೂ ಕಳುಹಿಸಬಹುದು.</li>
                            <li>• ಪ್ರಬಂಧ ಚಿಕ್ಕದಾಗಿದ್ದರೂ ಪರವಾಗಿಲ್ಲ, ಚೊಕ್ಕವಾಗಿದ್ದು ಓದುವಂತಿರಬೇಕು.</li>
                            <li>• ಪ್ರತೀ ವಿಭಾಗದಲ್ಲೂ ಇಬ್ಬರಿಗೆ ಪ್ರಶಂಸನಾ ಪತ್ರ ನೀಡಲಾಗುವುದು.</li>
                            <li>• ಕೊನೆಯ ದಿನಾಂಕ : {{ $competition->end_date->format('M d, Y') }}</li>
                            <li>• ಷರತ್ತುಗಳು ಅನ್ವಯಿಸುತ್ತವೆ</li>

                        </ul>
                    </div>

                    <!-- Competition Status -->
                    <!-- <div style="background: #fef3c7; border-radius: 0.5rem; padding: 1rem;">
                        <div style="display: flex; align-items: center;">
                            <svg style="width: 1.25rem; height: 1.25rem; color: #d97706; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <div>
                                <h3 style="font-size: 0.875rem; font-weight: 500; color: #92400e;">Important Notice</h3>
                                <p style="font-size: 0.875rem; color: #b45309; margin-top: 0.25rem;">
                                    Submissions are only accepted between {{ $competition->start_date->format('M d, Y') }} and {{ $competition->end_date->format('M d, Y') }}.
                                </p>
                            </div>
                        </div>
                    </div> -->

                    <!-- Submit Button -->
                    <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                        <a href="{{ route('competitions.show', $competition) }}" 
                           style="padding: 0.5rem 1rem; border: 1px solid #d1d5db; border-radius: 0.5rem; color: #374151; text-decoration: none; transition: background-color 0.2s;"
                           onmouseover="this.style.background='#f9fafb'" 
                           onmouseout="this.style.background='white'">
                            Cancel
                        </a>
                        <button type="submit" 
                                style="padding: 0.5rem 1.5rem; background: #2563eb; color: white; font-weight: 500; border-radius: 0.5rem; border: none; cursor: pointer; transition: background-color 0.2s;"
                                onmouseover="this.style.background='#1d4ed8'" 
                                onmouseout="this.style.background='#2563eb'">
                            ನಮೂದನ್ನು ಸಲ್ಲಿಸಿ/Submit Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('submission_file');
    const filePreview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    const fileSize = document.getElementById('file-size');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            filePreview.classList.remove('hidden');
        } else {
            filePreview.classList.add('hidden');
        }
    });

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
});
</script>
@endsection
