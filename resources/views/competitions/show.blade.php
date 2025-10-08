@extends('layouts.app')

@section('title', $competition->title)

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <div style="max-width: 800px; margin: 0 auto;">
        <!-- Back Button -->
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('competitions.index') }}" 
               style="display: inline-flex; align-items: center; color: #2563eb; text-decoration: none; transition: color 0.2s;"
               onmouseover="this.style.color='#1d4ed8'" 
               onmouseout="this.style.color='#2563eb'">
                <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Competitions
            </a>
        </div>

        <!-- Competition Details -->
        <div style="background: white; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden;">
            <div style="padding: 2rem;">
                <!-- Header -->
                <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 1.5rem;">
                    <div>
                        <h1 style="font-size: 1.875rem; font-weight: bold; color: #111827; margin-bottom: 0.5rem;">
                            {{ $competition->title }}
                        </h1>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 500; background: #dbeafe; color: #1e40af;">
                                {{ $competition->type }}
                            </span>
                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 500; 
                                @if($competition->status === 'active') background: #dcfce7; color: #166534; @else background: #f3f4f6; color: #374151; @endif">
                                {{ ucfirst($competition->status) }}
                            </span>
                            
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div style="margin-bottom: 2rem;">
                    <h2 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 1rem;">Description</h2>
                    <div style="color: #374151; line-height: 1.6;">
                        {!! nl2br(e($competition->description)) !!}
                    </div>
                </div>

                <!-- Competition Details -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div style="background: #f9fafb; border-radius: 0.5rem; padding: 1.5rem;">
                        <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin-bottom: 1rem;">Competition Details</h3>
                        <div>
                            <div style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                                <svg style="width: 1.25rem; height: 1.25rem; color: #9ca3af; margin-right: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <div>
                                    <span style="font-size: 0.875rem; color: #6b7280;">Target Audience:</span>
                                    <span style="margin-left: 0.5rem; color: #111827; font-weight: 500;">
                                        @switch($competition->target_role)
                                            @case('above_puc')
                                                Above PUC Students
                                                @break
                                            @case('below_puc')
                                                Below PUC Students
                                                @break
                                            @case('both')
                                                All 
                                                @break
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                                <svg style="width: 1.25rem; height: 1.25rem; color: #9ca3af; margin-right: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <div>
                                    <span style="font-size: 0.875rem; color: #6b7280;">Duration:</span>
                                    <span style="margin-left: 0.5rem; color: #111827; font-weight: 500;">
                                        {{ $competition->start_date->format('M d, Y') }} - {{ $competition->end_date->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                                <svg style="width: 1.25rem; height: 1.25rem; color: #9ca3af; margin-right: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <span style="font-size: 0.875rem; color: #6b7280;">Submissions:</span>
                                    <span style="margin-left: 0.5rem; color: #111827; font-weight: 500;">
                                        {{ $competition->getSubmissionCount() }}/15
                                    </span>
                                    @if($competition->hasReachedSubmissionLimit())
                                        <span style="margin-left: 0.5rem; color: #dc2626; font-weight: 500;">(Closed)</span>
                                    @else
                                        <span style="margin-left: 0.5rem; color: #16a34a; font-weight: 500;">({{ $competition->getRemainingSubmissions() }} slots remaining)</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="background: #f9fafb; border-radius: 0.5rem; padding: 1.5rem;">
                        <div>
                            @php
                                $now = \Carbon\Carbon::now()->startOfDay();
                                $startDate = \Carbon\Carbon::parse($competition->start_date)->startOfDay();
                                $endDate = \Carbon\Carbon::parse($competition->end_date)->endOfDay();
                            @endphp
                            @if($competition->isSubmissionOpen() && !$competition->hasReachedSubmissionLimit())
                                <div style="display: flex; align-items: center; color: #16a34a; margin-bottom: 0.5rem;">
                                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span style="font-weight: 500;">Submissions are currently open</span>
                                </div>
                            @elseif($competition->isSubmissionOpen() && $competition->hasReachedSubmissionLimit())
                                <div style="display: flex; align-items: center; color: #dc2626; margin-bottom: 0.5rem;">
                                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span style="font-weight: 500;">Submissions closed - Only 15 submissions allowed</span>
                                </div>
                            @elseif($now->lt($startDate))
                                <div style="display: flex; align-items: center; color: #0369a1; margin-bottom: 0.5rem;">
                                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span style="font-weight: 500;">Submissions will open on {{ $startDate->format('M d, Y') }}</span>
                                </div>
                            @else
                                <div style="display: flex; align-items: center; color: #dc2626; margin-bottom: 0.5rem;">
                                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span style="font-weight: 500;">Submissions closed on {{ $endDate->format('M d, Y') }}</span>
                                </div>
                            @endif

                            @auth
                                @if($userSubmission)
                                    <div style="margin-top: 1rem; padding: 1rem; background: #dbeafe; border-radius: 0.5rem;">
                                        <div style="display: flex; align-items: center; color: #2563eb;">
                                            <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span style="font-weight: 500;">ನೀವು ಈಗಾಗಲೇ ಒಂದು ನಮೂದನ್ನು ಸಲ್ಲಿಸಿದ್ದೀರಿ./You have already submitted an entry</span>
                                        </div>
                                        <p style="font-size: 0.875rem; color: #2563eb; margin-top: 0.25rem;">
                                            Submitted on {{ $userSubmission->submitted_date->format('M d, Y') }}
                                        </p>
                                    </div>
                                @elseif($competition->userHasRequiredRole(auth()->user()) && $competition->isSubmissionOpen() && !$competition->hasReachedSubmissionLimit())
                                    @php
                                        $isStudent = auth()->user()->hasAnyRole(['above_puc', 'below_puc']);
                                        $isSubscriber = auth()->user()->activeSubscriptions()->exists();
                                    @endphp
                                    @if($isStudent || $isSubscriber)
                                        <div style="margin-top: 1rem;">
                                            <a href="{{ route('competitions.submit', $competition) }}" 
                                               style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: #16a34a; color: white; font-weight: 500; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s;"
                                               onmouseover="this.style.background='#15803d'" 
                                               onmouseout="this.style.background='#16a34a'">
                                                <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                                </svg>
                                                ನಿಮ್ಮ ನಮೂದನ್ನು ಸಲ್ಲಿಸಿ/Submit Your Entry
                                            </a>
                                        </div>
                                    @else
                                        <div style="margin-top: 1rem; padding: 1rem; background: #fef3c7; border-radius: 0.5rem;">
                                            <div style="display: flex; align-items: center; color: #d97706;">
                                                <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                                <span style="font-weight: 500;">ಚಂದಾದಾರಿಕೆ ಅಗತ್ಯ/Subscription Required</span>
                                            </div>
                                            <p style="font-size: 0.875rem; color: #d97706; margin-top: 0.25rem;">
                                                ನೀವು ಸ್ಪರ್ಧೆಗಳಲ್ಲಿ ಭಾಗವಹಿಸಲು ಚಂದಾದಾರಿಕೆ ಖರೀದಿಸಬೇಕು. ದಯವಿಟ್ಟು ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳನ್ನು ಪರಿಶೀಲಿಸಿ./You need to purchase a subscription to participate in competitions. Please check subscription plans.
                                            </p>
                                            <div style="margin-top: 0.75rem;">
                                                <a href="{{ route('subscription.options') }}" 
                                                   style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: #2563eb; color: white; font-weight: 500; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s;"
                                                   onmouseover="this.style.background='#1d4ed8'" 
                                                   onmouseout="this.style.background='#2563eb'">
                                                    <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                                    </svg>
                                                    ಚಂದಾದಾರಿಕೆ ಯೋಜನೆಗಳು/Subscription Plans
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @elseif($competition->userHasRequiredRole(auth()->user()) && $competition->isSubmissionOpen() && $competition->hasReachedSubmissionLimit())
                                    <div style="margin-top: 1rem; padding: 1rem; background: #fef2f2; border-radius: 0.5rem;">
                                        <div style="display: flex; align-items: center; color: #dc2626;">
                                            <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span style="font-weight: 500;">ಸಲ್ಲಿಕೆಗಳು ಮುಚ್ಚಲ್ಪಟ್ಟಿವೆ - ಕೇವಲ 15 ಸಲ್ಲಿಕೆಗಳಿಗೆ ಮಾತ್ರ ಅವಕಾಶವಿದೆ./Submissions closed - Only 15 submissions allowed</span>
                                        </div>
                                        <p style="font-size: 0.875rem; color: #dc2626; margin-top: 0.25rem;">
                                            ಈ ಸ್ಪರ್ಧೆಯು ಗರಿಷ್ಠ ಸಂಖ್ಯೆಯ ಸಲ್ಲಿಕೆಗಳನ್ನು (15) ತಲುಪಿದೆ./This competition has reached the maximum number of submissions (15).
                                        </p>
                                    </div>
                                @elseif(!$competition->userHasRequiredRole(auth()->user()))
                                    <div style="margin-top: 1rem; padding: 1rem; background: #fef3c7; border-radius: 0.5rem;">
                                        <div style="display: flex; align-items: center; color: #d97706;">
                                            <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            <span style="font-weight: 500;">ನೀವು ಈ ಸ್ಪರ್ಧೆಗೆ ಅರ್ಹರಲ್ಲ./You are not eligible for this competition</span>
                                        </div>
                                        <p style="font-size: 0.875rem; color: #d97706; margin-top: 0.25rem;">
                                            This competition is for {{ $competition->target_role === 'both' ? 'all' : ($competition->target_role === 'above_puc' ? 'above PUC students' : 'below PUC students') }}.
                                        </p>
                                    </div>
                                @elseif($competition->userHasRequiredRole(auth()->user()) && !$competition->isSubmissionOpen())
                                    @php
                                        $now = \Carbon\Carbon::now()->startOfDay();
                                        $startDate = \Carbon\Carbon::parse($competition->start_date)->startOfDay();
                                        $endDate = \Carbon\Carbon::parse($competition->end_date)->endOfDay();
                                    @endphp
                                    @if($now->gt($endDate))
                                        <div style="margin-top: 1rem; padding: 1rem; background: #f0f9ff; border-radius: 0.5rem;">
                                            <div style="display: flex; align-items: center; color: #0369a1;">
                                                <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span style="font-weight: 500;">Submissions closed on {{ $endDate->format('M d, Y') }}</span>
                                            </div>
                                            <p style="font-size: 0.875rem; color: #0369a1; margin-top: 0.25rem;">ಸಲ್ಲಿಕೆ ಅವಧಿ ಮುಗಿದಿದೆ./The submission period has ended.</p>
                                        </div>
                                    @endif
                                @endif
                            @else
                                <div style="margin-top: 1rem; padding: 1rem; background: #f9fafb; border-radius: 0.5rem;">
                                    <p style="color: #6b7280; font-size: 0.875rem;">
                                        Please <a href="{{ route('login') }}" style="color: #2563eb; text-decoration: none;" onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">login</a> to submit your entry.
                                    </p>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
