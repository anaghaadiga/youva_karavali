@extends('layouts.app')

@section('title', 'Competitions')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('dashboard') }}" 
               style="display: inline-flex; align-items: center; color: #2563eb; text-decoration: none; transition: color 0.2s;"
               onmouseover="this.style.color='#1d4ed8'" 
               onmouseout="this.style.color='#2563eb'">
                <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Dashboard
            </a>
        </div>
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: bold; color: #1f2937; margin-bottom: 1rem;">ಪಾಕ್ಷಿಕ ಪ್ರಬಂಧ ಸ್ಪರ್ಧೆ/Fortnight Essay Competition
</h1>
        <p style="font-size: 1.125rem; color: #6b7280;">ಅತ್ಯಾಕರ್ಷಕ ಸ್ಪರ್ಧೆಗಳಲ್ಲಿ ಭಾಗವಹಿಸಿ ಮತ್ತು ನಿಮ್ಮ ಪ್ರತಿಭೆಯನ್ನು ಪ್ರದರ್ಶಿಸಿ!</p>
    </div>

        @if($competitions->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                @foreach($competitions as $competition)
                    <div style="background: white; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden; transition: box-shadow 0.3s;">
                        <div style="padding: 1.5rem;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                                <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 500; background: #dbeafe; color: #1e40af;">
                                    {{ $competition->type }}
                                </span>
                                <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 500; 
                                    @if($competition->status === 'active') background: #dcfce7; color: #166534; @else background: #f3f4f6; color: #374151; @endif">
                                    {{ ucfirst($competition->status) }}
                                </span>
                            </div>

                            <h3 style="font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 0.75rem;">
                                {{ $competition->title }}
                            </h3>

                            <!-- <p style="color: #6b7280; margin-bottom: 1rem; line-height: 1.5;">
                                {{ $competition->description }}
                            </p> -->

                            <div style="margin-bottom: 1rem;">
                                <div style="display: flex; align-items: center; margin-bottom: 0.5rem; font-size: 0.875rem; color: #6b7280;">
                                    <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Target: 
                                    @switch($competition->target_role)
                                        @case('above_puc')
                                            Above PUC
                                            @break
                                        @case('below_puc')
                                            Below PUC
                                            @break
                                        @case('both')
                                            All
                                            @break
                                    @endswitch
                                </div>
                                <div style="display: flex; align-items: center; margin-bottom: 0.5rem; font-size: 0.875rem; color: #6b7280;">
                                    <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $competition->start_date->format('M d, Y') }} - {{ $competition->end_date->format('M d, Y') }}
                                </div>
                                <div style="display: flex; align-items: center; margin-bottom: 0.5rem; font-size: 0.875rem; color: #6b7280;">
                                    <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    @php
                                        $now = \Carbon\Carbon::now()->startOfDay();
                                        $startDate = \Carbon\Carbon::parse($competition->start_date)->startOfDay();
                                    @endphp
                                    @if($now->lt($startDate))
                                        Starts on {{ $startDate->format('M d, Y') }}
                                    @else
                                        Submissions: {{ $competition->isSubmissionOpen() ? 'Open' : 'Closed' }}
                                    @endif
                                </div>
                            </div>

                            <div style="display: flex; gap: 0.75rem;">
                                <a href="{{ route('competitions.show', $competition) }}" 
                                   style="flex: 1; background: #2563eb; color: white; font-weight: 500; padding: 0.5rem 1rem; border-radius: 0.5rem; text-align: center; text-decoration: none; transition: background-color 0.2s;"
                                   onmouseover="this.style.background='#1d4ed8'" 
                                   onmouseout="this.style.background='#2563eb'">
                                    View Details
                                </a>
                                
                                @auth
                                    @if($competition->canUserSubmit(auth()->user()))
                                        <a href="{{ route('competitions.submit', $competition) }}" 
                                           style="flex: 1; background: #16a34a; color: white; font-weight: 500; padding: 0.5rem 1rem; border-radius: 0.5rem; text-align: center; text-decoration: none; transition: background-color 0.2s;"
                                           onmouseover="this.style.background='#15803d'" 
                                           onmouseout="this.style.background='#16a34a'">
                                            Submit Entry
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 3rem 0;">
                <svg style="margin: 0 auto; height: 3rem; width: 3rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                <h3 style="margin-top: 0.5rem; font-size: 0.875rem; font-weight: 500; color: #111827;">No competitions available</h3>
                <p style="margin-top: 0.25rem; font-size: 0.875rem; color: #6b7280;">Check back later for new competitions.</p>
            </div>
        @endif

        @auth
            <div style="margin-top: 2rem; text-align: center;">
                <a href="{{ route('competitions.my-submissions') }}" 
                   style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; border: none; font-size: 0.875rem; font-weight: 500; border-radius: 0.375rem; color: white; background: #4f46e5; text-decoration: none; transition: background-color 0.2s;"
                   onmouseover="this.style.background='#4338ca'" 
                   onmouseout="this.style.background='#4f46e5'">
                    <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    ನನ್ನ ಸಲ್ಲಿಕೆಗಳನ್ನು ವೀಕ್ಷಿಸಿ/View My Submissions
                </a>
            </div>
        @endauth
    </div>
</div>
@endsection
