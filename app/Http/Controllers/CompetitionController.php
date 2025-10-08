<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CompetitionController extends Controller
{
    /**
     * Display a listing of active competitions
     */
    public function index()
    {
        $competitions = Competition::getVisibleCompetitions();
        
        return view('competitions.index', compact('competitions'));
    }

    /**
     * Display the specified competition
     */
    public function show(Competition $competition)
    {
        // Check if user can view this competition
        if (!$competition->isActive()) {
            abort(404, 'Competition not found or inactive.');
        }

        $userSubmission = null;
        if (Auth::check()) {
            $userSubmission = $competition->submissions()
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('competitions.show', compact('competition', 'userSubmission'));
    }

    /**
     * Show the form for submitting to a competition
     */
    public function submit(Competition $competition)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to submit your entry.');
        }

        // Check if user can submit to this competition
        if (!$competition->canUserSubmit(Auth::user())) {
            $errorMessage = 'You are not eligible to submit to this competition.';
            
            // Check specific reasons for rejection
            if (!$competition->userHasRequiredRole(Auth::user())) {
                $errorMessage = 'You are not eligible to submit to this competition based on your role.';
            } elseif (!$competition->isSubmissionOpen()) {
                $errorMessage = 'Submissions are currently closed for this competition.';
            } elseif ($competition->hasReachedSubmissionLimit()) {
                $errorMessage = 'Submissions are closed. Only 15 submissions are allowed for this competition.';
            }
            
            return redirect()->route('competitions.show', $competition)
                ->with('error', $errorMessage);
        }

        // Check if user has already submitted
        $existingSubmission = $competition->submissions()
            ->where('user_id', Auth::id())
            ->first();

        if ($existingSubmission) {
            return redirect()->route('competitions.show', $competition)
                ->with('error', 'You have already submitted an entry for this competition.');
        }

        return view('competitions.submit', compact('competition'));
    }

    /**
     * Store a new submission
     */
    public function storeSubmission(Request $request, Competition $competition)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to submit your entry.');
        }

        // Validate submission eligibility
        if (!$competition->canUserSubmit(Auth::user())) {
            $errorMessage = 'You are not eligible to submit to this competition.';
            
            // Check specific reasons for rejection
            if (!$competition->userHasRequiredRole(Auth::user())) {
                $errorMessage = 'You are not eligible to submit to this competition based on your role.';
            } elseif (!$competition->isSubmissionOpen()) {
                $errorMessage = 'Submissions are currently closed for this competition.';
            } elseif ($competition->hasReachedSubmissionLimit()) {
                $errorMessage = 'Submissions are closed. Only 15 submissions are allowed for this competition.';
            }
            
            return redirect()->route('competitions.show', $competition)
                ->with('error', $errorMessage);
        }

        // Check if user has already submitted
        $existingSubmission = $competition->submissions()
            ->where('user_id', Auth::id())
            ->first();

        if ($existingSubmission) {
            return redirect()->route('competitions.show', $competition)
                ->with('error', 'You have already submitted an entry for this competition.');
        }

        // Validate the file upload
        $request->validate([
            'submission_file' => [
                'required',
                'file',
                'max:10240', // 10MB max
                'mimes:pdf,jpg,jpeg,png'
            ]
        ]);

        try {
            $file = $request->file('submission_file');
            $user = Auth::user();
            
            // Generate filename: {studentname}_{email}.{ext}
            $studentName = Str::slug($user->name);
            $email = $user->email;
            $extension = $file->getClientOriginalExtension();
            $filename = $studentName . '_' . $email . '.' . $extension;
            
            // Store file in student_competitions folder
            $filePath = $file->storeAs('student_competitions', $filename, 'public');

            // Create submission record
            CompetitionSubmission::create([
                'competition_id' => $competition->id,
                'user_id' => $user->id,
                'file_path' => $filePath,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'submitted_date' => now()->toDateString(),
            ]);

            return redirect()->route('competitions.show', $competition)
                ->with('success', 'Your submission has been uploaded successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to upload your submission. Please try again.');
        }
    }

    /**
     * Download a submission file (admin only)
     */
    public function downloadSubmission(CompetitionSubmission $submission)
    {
        // Only admin can download files
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access. Only administrators can download files.');
        }

        if (!$submission->fileExists()) {
            abort(404, 'File not found.');
        }

        return response()->download(storage_path('app/public/' . $submission->file_path));
    }

    /**
     * Get competitions where user can submit
     */
    public function mySubmissions()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $submissions = Auth::user()->competitionSubmissions()
            ->with('competition')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('competitions.my-submissions', compact('submissions'));
    }
}
