<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ConsentController;

/*
|--------------------------------------------------------------------------
| Web Routes — Sandbox Version
|--------------------------------------------------------------------------
|
| SECURITY NOTES:
| - No authorization policies applied yet
| - No admin role enforcement
| - No validation  XSS possible
| - Open Redirect vulnerability is intentional
| - Logs are visible to any authenticated user
|
| Secure all these aspects TODO
|
*/

// ------------- Home page -------------
// Redirect the homepage to the list of ideas
Route::get('/', function () {
    return redirect()->route('ideas.index');
});
Route::get('/dashboard', function () {
    return redirect()->route('ideas.index');
});
// ------------- Protected routes (authentication required) -------------
Route::middleware(['auth'])->group(function () {

    // Full CRUD for ideas
    Route::resource('ideas', IdeaController::class);

    // Create comment on an idea
    Route::post('/ideas/{idea}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    // Delete a comment (no policy yet → intentional vulnerability)
    Route::delete('/ideas/{idea}/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // Logs page — currently no admin restriction (intentional)
    Route::get('/logs', [LogController::class, 'index'])
        ->name('logs.index');
});

// ------------- Intentional Open Redirect Vulnerability -------------
Route::get('/redirect', [RedirectController::class, 'vulnerableRedirect'])
    ->name('redirect.vulnerable');

// ------------- RGPD / Cookie Consent Routes -------------
Route::post('/api/consent', [ConsentController::class, 'store'])->name('consent.store');
Route::get('/api/consent/status', [ConsentController::class, 'status'])->name('consent.status');
Route::post('/api/consent/reset', [ConsentController::class, 'reset'])->name('consent.reset');

// Page politique de confidentialité
Route::get('/privacy-policy', function () {
    return view('privacy.policy');
})->name('privacy.policy');

// ------------- Authentication routes from Breeze -------------
require __DIR__.'/auth.php';
