<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ConsentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

// Redirection page d'accueil
Route::get('/', function () {
    return redirect()->route('ideas.index');
});
Route::get('/dashboard', function () {
    return redirect()->route('ideas.index');
});

// Routes protégées (authentification requise)
Route::middleware(['auth'])->group(function () {

    // CRUD idées
    Route::resource('ideas', IdeaController::class);

    // Commentaires
    Route::post('/ideas/{idea}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::get('/ideas/{idea}/comments/{comment}/edit', [CommentController::class, 'edit'])
        ->name('comments.edit');

    Route::put('/ideas/{idea}/comments/{comment}', [CommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/ideas/{idea}/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // Logs admin
    Route::get('/logs', [LogController::class, 'index'])
        ->middleware('admin')
        ->name('logs.index');

    Route::post('/logs/purge', [LogController::class, 'purge'])
        ->middleware('admin')
        ->name('logs.purge');

    // Gestion des comptes (admin seulement)
    Route::get('/admin/users', [UserController::class, 'index'])
        ->middleware('admin')
        ->name('admin.users.index');

    Route::patch('/admin/users/{user}/toggle-admin', [UserController::class, 'toggleAdmin'])
        ->middleware('admin')
        ->name('admin.users.toggle-admin');

    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])
        ->middleware('admin')
        ->name('admin.users.destroy');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Vulnérabilité Open Redirect intentionnelle
Route::get('/redirect', [RedirectController::class, 'vulnerableRedirect'])
    ->name('redirect.vulnerable');

// Consentement cookies RGPD
Route::post('/api/consent', [ConsentController::class, 'store'])->name('consent.store');
Route::get('/api/consent/status', [ConsentController::class, 'status'])->name('consent.status');
Route::post('/api/consent/reset', [ConsentController::class, 'reset'])->name('consent.reset');

// Politique de confidentialité
Route::get('/privacy-policy', function () {
    return view('privacy.policy');
})->name('privacy.policy');

// Routes d'authentification Breeze
require __DIR__.'/auth.php';
