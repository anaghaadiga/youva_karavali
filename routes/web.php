<?php

use App\Livewire\Form;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscribeController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\OfflinePurchaseController;
use App\Http\Controllers\StudentSubscriptionController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\SubscriptionPaperController;
use App\Http\Controllers\RegisterOthersController;

Route::get('form', Form::class);

Route::redirect('login-redirect', 'login')->name('login');

// Payment callback route (outside auth middleware for testing)
Route::post('/subscription/payment/callback', [App\Http\Controllers\SubscriptionController::class, 'handlePaymentCallback'])->name('subscription.payment.callback');

// Register Others Payment Callback (outside auth middleware for payment callbacks)
Route::post('/register-others/payment/callback', [App\Http\Controllers\RegisterOthersController::class, 'handlePaymentCallback'])->name('register.others.payment.callback');
Route::get('/register-others/payment/callback', [App\Http\Controllers\RegisterOthersController::class, 'handlePaymentCallback'])->name('register.others.payment.callback.get');

// Explicit logout route 
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('web');

// Default auth routes
Auth::routes();

// Apply redirect flow middleware specifically for register and subscribe entry points
Route::middleware('redirect.register.flow')->group(function () {
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    // If your app also links directly to subscription entry points for logged-in users, protect them here as well
    Route::get('/subscribe', [SubscriptionController::class, 'showForm'])->name('subscribe.form.guard');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', function () {
    // if (auth()->check()) {
    //     return redirect()->route('dashboard'); // or subscriber/student dashboard
    // }
    return view('index'); // guests see homepage
});

// Public About page
Route::view('/about', 'about')->name('about');

// Contact form
Route::view('/contact', 'contact')->name('contact.show');
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');

// Complete profile routes
Route::middleware(['auth'])->group(function () {
    Route::get('/complete-profile', [App\Http\Controllers\CompleteProfileController::class, 'show'])->name('complete-profile');
    Route::post('/complete-profile', [App\Http\Controllers\CompleteProfileController::class, 'store'])->name('complete-profile.store');
    
    // Unified dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Subscription routes
    Route::get('/subscription/options', [App\Http\Controllers\SubscriptionController::class, 'showOptions'])->name('subscription.options');
Route::get('/subscription/form', [App\Http\Controllers\SubscriptionController::class, 'showSubscriptionForm'])->name('subscription.form');
Route::get('/subscribe/start/{type}', function ($type) {
    request()->merge(['type' => $type]);
    return app(\App\Http\Controllers\SubscriptionController::class)->showSubscriptionForm(request());
})->whereIn('type', ['online','offline'])->name('subscribe.start');
    Route::post('/subscription/process', [App\Http\Controllers\SubscriptionController::class, 'processSubscription'])->name('subscription.process');
    Route::get('/test-payment-callback', function() {
        return response()->json(['message' => 'Test route working']);
    });
    
    // Papers routes (for online subscribers)
    Route::get('/papers', [App\Http\Controllers\SubscriptionPaperController::class, 'index'])->name('papers.index');
    Route::get('/papers/{id}', [App\Http\Controllers\SubscriptionPaperController::class, 'show'])->name('papers.show');
    Route::get('/papers/{id}/serve', [App\Http\Controllers\SubscriptionPaperController::class, 'servePdf'])->name('papers.serve');
    Route::get('/papers/{id}/pdf', [SubscriptionPaperController::class, 'servePdf'])->name('papers.pdf');

    Route::get('/register-others/', [RegisterOthersController::class, 'showForm'])->name('register.others.form');
    Route::post('/register-others', [RegisterOthersController::class, 'processForm'])->name('register.others.process');

});


Route::middleware(['auth'])->group(function () {
    Route::get('/subscribe', [SubscriptionController::class, 'showForm'])->name('subscribe.form');
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe.submit');
    Route::post('/payment/success', [SubscriptionController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/failed', [SubscriptionController::class, 'paymentFailed'])->name('payment.failed');
});

// Offline purchase
Route::get('/buy-paper', [OfflinePurchaseController::class, 'form'])->name('offline.buy');
Route::post('/buy-paper', [OfflinePurchaseController::class, 'createOrder'])->name('offline.buy.submit');
Route::post('/offline/payment/success', [OfflinePurchaseController::class, 'paymentSuccess'])->name('offline.payment.success');

// Subscriber-only routes
Route::middleware(['auth', 'role.subscriber'])->group(function () {
    Route::get('/dashboard/subscriber', [App\Http\Controllers\SubscriberDashboardController::class, 'index'])->name('subscriber.dashboard');
    Route::get('/subscriber/view/{paperId}', [App\Http\Controllers\SubscriberDashboardController::class, 'viewPaper'])->name('subscriber.view');
    Route::get('/subscriber/pdf/{paperId}', [App\Http\Controllers\SubscriberDashboardController::class, 'servePdf'])->name('subscriber.pdf.direct');
});

// Student-only routes
Route::middleware(['auth', 'role.student'])->group(function () {
    Route::get('/dashboard/student', [App\Http\Controllers\StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/student/view/{paperId}', [App\Http\Controllers\StudentDashboardController::class, 'viewPaper'])->name('student.view');
    Route::get('/student/pdf/{paperId}', [App\Http\Controllers\StudentDashboardController::class, 'servePdf'])->name('student.pdf.direct');
    
    // Student subscription routes
    Route::get('/student/subscribe', [App\Http\Controllers\StudentSubscriptionController::class, 'showForm'])->name('student.subscribe');
    Route::post('/student/subscribe', [App\Http\Controllers\StudentSubscriptionController::class, 'subscribe'])->name('student.subscribe.submit');
    Route::post('/student/payment/success', [App\Http\Controllers\StudentSubscriptionController::class, 'paymentSuccess'])->name('student.payment.success');
    Route::get('/student/payment/failed', [App\Http\Controllers\StudentSubscriptionController::class, 'paymentFailed'])->name('student.payment.failed');
    
});

// Competition routes (accessible by both students and subscribers)
Route::middleware(['auth'])->group(function () {
    Route::get('/competitions/my-submissions', [CompetitionController::class, 'mySubmissions'])->name('competitions.my-submissions');
    Route::get('/competitions/{competition}/submit', [CompetitionController::class, 'submit'])->name('competitions.submit');
    Route::post('/competitions/{competition}/submit', [CompetitionController::class, 'storeSubmission'])->name('competitions.store-submission');
    Route::get('/competitions/submission/{submission}/download', [CompetitionController::class, 'downloadSubmission'])->name('competitions.download-submission');
    
    // Article upload routes (accessible by all authenticated users)
    Route::get('/student/upload-article', [App\Http\Controllers\StudentArticleController::class, 'showUploadForm'])->name('student.article.upload');
    Route::post('/student/upload-article', [App\Http\Controllers\StudentArticleController::class, 'uploadArticle'])->name('student.article.upload.submit');
    Route::get('/student/my-articles', [App\Http\Controllers\StudentArticleController::class, 'myArticles'])->name('student.article.my-articles');
    Route::get('/student/download-article/{id}', [App\Http\Controllers\StudentArticleController::class, 'downloadMyArticle'])->name('student.article.download');
    
    // Register Others Routes
    Route::get('/register-others', [App\Http\Controllers\RegisterOthersController::class, 'showForm'])->name('register.others.form');
    Route::post('/register-others', [App\Http\Controllers\RegisterOthersController::class, 'processForm'])->name('register.others.process');
    Route::post('/register-others/plan', [App\Http\Controllers\RegisterOthersController::class, 'processPlanSelection'])->name('register.others.plan.process');
    Route::get('/register-others/my-referrals', [App\Http\Controllers\RegisterOthersController::class, 'myReferrals'])->name('register.others.my-referrals');
    Route::get('/register-others/retry-payment/{subscriptionId}', [App\Http\Controllers\RegisterOthersController::class, 'retryPayment'])->name('register.others.retry.payment');
    
    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});

// Public competition routes
Route::get('/competitions', [CompetitionController::class, 'index'])->name('competitions.index');
Route::get('/competitions/{competition}', [CompetitionController::class, 'show'])->name('competitions.show');

