@extends('layouts.app')

@section('title', 'My Competition Submissions')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <!-- Header -->
        <div style="margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h1 style="font-size: 1.875rem; font-weight: bold; color: #111827;">ನನ್ನ ಸ್ಪರ್ಧೆಯ ಸಲ್ಲಿಕೆಗಳು/My Competition Submissions</h1>
                    <p style="font-size: 1.125rem; color: #6b7280; margin-top: 0.5rem;">ನಿಮ್ಮ ಸ್ಪರ್ಧೆಯ ನಮೂದುಗಳನ್ನು ವೀಕ್ಷಿಸಿ ಮತ್ತು ನಿರ್ವಹಿಸಿ</p>
                </div>
                <a href="{{ route('competitions.index') }}" 
                   style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: #2563eb; color: white; font-weight: 500; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s;"
                   onmouseover="this.style.background='#1d4ed8'" 
                   onmouseout="this.style.background='#2563eb'">
                    <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    ಹೆಚ್ಚಿನ ಸ್ಪರ್ಧೆಗಳನ್ನು ನೋಡಿ/Browse Competitions
                </a>
            </div>
        </div>

        @if($submissions->count() > 0)
            <div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem;">
                @foreach($submissions as $submission)
                    <div style="background: white; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden;">
                        <div style="padding: 1.5rem;">
                            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                                <div style="flex: 1;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                                        <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827;">
                                            {{ $submission->competition->title }}
                                        </h3>
                                        <span style="display: inline-flex; align-items: center; padding: 0.125rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; background: #dbeafe; color: #1e40af;">
                                            {{ $submission->competition->type }}
                                        </span>
                                    </div>

                                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                                        <div style="display: flex; align-items: center; font-size: 0.875rem; color: #6b7280;">
                                            <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <span style="font-weight: 500;">File:</span>
                                            <span style="margin-left: 0.25rem;">{{ $submission->file_name }}</span>
                                        </div>
                                        <div style="display: flex; align-items: center; font-size: 0.875rem; color: #6b7280;">
                                            <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2M9 8h6m-6 4h6m-6 4h6"></path>
                                            </svg>
                                            <span style="font-weight: 500;">Size:</span>
                                            <span style="margin-left: 0.25rem;">{{ $submission->formatted_file_size }}</span>
                                        </div>
                                        <div style="display: flex; align-items: center; font-size: 0.875rem; color: #6b7280;">
                                            <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span style="font-weight: 500;">Submitted:</span>
                                            <span style="margin-left: 0.25rem;">{{ $submission->submitted_date->format('M d, Y') }}</span>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 1rem; font-size: 0.875rem;">
                                        <div style="display: flex; align-items: center;">
                                            <span style="color: #6b7280; margin-right: 0.5rem;">Competition Status:</span>
                                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; 
                                                @if($submission->competition->status === 'active') background: #dcfce7; color: #166534; @else background: #f3f4f6; color: #374151; @endif">
                                                {{ ucfirst($submission->competition->status) }}
                                            </span>
                                        </div>
                                        <div style="display: flex; align-items: center;">
                                            <span style="color: #6b7280; margin-right: 0.5rem;">Submissions:</span>
                                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; 
                                                @if($submission->competition->isSubmissionOpen()) background: #dcfce7; color: #166534; @else background: #fecaca; color: #991b1b; @endif">
                                                {{ $submission->competition->isSubmissionOpen() ? 'Open' : 'Closed' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-left: 1rem;">
                                    <a href="{{ route('competitions.show', $submission->competition) }}" 
                                       style="display: inline-flex; align-items: center; padding: 0.5rem 0.75rem; font-size: 0.875rem; font-weight: 500; color: #2563eb; text-decoration: none; transition: color 0.2s;"
                                       onmouseover="this.style.color='#1d4ed8'" 
                                       onmouseout="this.style.color='#2563eb'">
                                        <svg style="width: 1rem; height: 1rem; margin-right: 0.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        ಸ್ಪರ್ಧೆಯನ್ನು ವೀಕ್ಷಿಸಿ/View Competition
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 3rem 0;">
                <svg style="margin: 0 auto; height: 3rem; width: 3rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 style="margin-top: 0.5rem; font-size: 0.875rem; font-weight: 500; color: #111827;">ಇನ್ನೂ ಯಾವುದೇ ಸಲ್ಲಿಕೆಗಳಿಲ್ಲ/No submissions yet</h3>
                <p style="margin-top: 0.25rem; font-size: 0.875rem; color: #6b7280;">ನೀವು ಇನ್ನೂ ಯಾವುದೇ ಸ್ಪರ್ಧೆಯ ನಮೂದುಗಳನ್ನು ಸಲ್ಲಿಸಿಲ್ಲ.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="{{ route('competitions.index') }}" 
                       style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; border: none; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); font-size: 0.875rem; font-weight: 500; border-radius: 0.375rem; color: white; background: #2563eb; text-decoration: none; transition: background-color 0.2s;"
                       onmouseover="this.style.background='#1d4ed8'" 
                       onmouseout="this.style.background='#2563eb'">
                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        ಹೆಚ್ಚಿನ ಸ್ಪರ್ಧೆಗಳನ್ನು ನೋಡಿ/Browse Competitions
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
