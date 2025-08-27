<?php

use App\Http\Controllers\Director\ProjectController as DirectorProjectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Standard welcome route
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Main dashboard route, accessible to any authenticated user
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes from Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.read.all');
});

// Surveyor-specific routes
Route::middleware(['auth', 'verified', 'role:Surveyor'])->group(function () {
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    // A future route for surveyors to see their own projects
    // Route::get('/my-projects', [ProjectController::class, 'index'])->name('projects.index');
});

// Director-specific routes
Route::middleware(['auth', 'verified', 'role:Director'])->name('director.')->prefix('director')->group(function () {
    Route::get('/dashboard', [DirectorProjectController::class, 'index'])->name('dashboard');
    Route::get('/projects/{project}', [DirectorProjectController::class, 'show'])->name('projects.show');
    Route::patch('/projects/{project}/approve', [DirectorProjectController::class, 'approve'])->name('projects.approve');
    Route::post('/projects/{project}/revision', [DirectorProjectController::class, 'requestRevision'])->name('projects.revision');
});


// Include the Breeze auth routes
require __DIR__.'/auth.php';
