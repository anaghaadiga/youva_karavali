<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the article upload form.
     */
    public function showUploadForm()
    {
        $user = Auth::user();
        
        // Check if user is eligible to upload
        $isStudent = $user->hasAnyRole(['above_puc', 'below_puc']);
        $isSubscriber = $user->activeSubscriptions()->exists();
        $canUpload = $isStudent || $isSubscriber;

        return view('student.upload-article', compact('canUpload', 'isStudent', 'isSubscriber'));
    }

    /**
     * Handle article upload.
     */
    public function uploadArticle(Request $request)
    {
        // dd($request->all(), $request->file('article_file'));
        $user = Auth::user();

        // Students can upload without a subscription; others need an active subscription
        $isStudent = $user->hasAnyRole(['above_puc', 'below_puc']);
        $isSubscriber = $user->activeSubscriptions()->exists();

        if (!$isStudent && !$isSubscriber) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'You need an active subscription to upload articles.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'article_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', 
        ]);

        try {
            $user = Auth::user();
            $file = $request->file('article_file');
            // dd($file);
            // Get file extension
            $extension = $file->getClientOriginalExtension();
            
            // Create filename in format: studentname_email.extension
            $studentName = Str::slug($user->name, '');
            $phone = $user->phone;
            $fileName = $studentName . '_' . $phone . '.' . $extension;
            
            // Ensure the directory exists
            $directory = 'student_articles';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            // Store the file
            $filePath = $file->storeAs($directory, $fileName, 'public');
            // dd($filePath);
            // Create article record
            $article = Article::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'description' => $request->description,
                'file_path' => $filePath,
                'uploaded_date' => now(),
            ]);
            // dd($article);

            return redirect()->route('dashboard')
                ->with('success', 'Article uploaded successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to upload article. Please try again.');
        }
    }

    /**
     * Show user's uploaded articles.
     */
    public function myArticles()
    {
        $user = Auth::user();
        
        // Get user's uploaded articles with pagination
        $myArticles = Article::where('user_id', $user->id)
            ->orderBy('uploaded_date', 'desc')
            ->paginate(10); // 10 articles per page

        return view('student.my-articles', compact('myArticles'));
    }

    /**
     * Download user's own article.
     */
    public function downloadMyArticle($id)
    {
        $user = Auth::user();
        $article = Article::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (!Storage::disk('public')->exists($article->file_path)) {
            abort(404, 'File not found.');
        }

        $fileName = $user->name . '_' . $user->email . '.' . $article->file_extension;
        
        // Get the file content
        $fileContent = Storage::disk('public')->get($article->file_path);
        
        // Get the MIME type
        $mimeType = Storage::disk('public')->mimeType($article->file_path);
        
        // Properly encode the filename for HTTP headers
        $encodedFileName = rawurlencode($fileName);
        
        // Create response with proper headers
        return response($fileContent, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"; filename*=UTF-8\'\'' . $encodedFileName,
            'Content-Length' => strlen($fileContent),
        ]);
    }
}
