<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController, AssignmentController, SubmissionController,
    ResultController, MessageController, ProfileController
};

// Send home to the portal
Route::redirect('/', '/dashboard');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // -------- Assignments --------
    // Everyone logged in: list & show
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');

    // Teacher/Admin only: create/store/edit/update/destroy
    Route::middleware('role:teacher,admin')->group(function () {
        Route::get('/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('/assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    });

    // -------- Submissions --------
    Route::post('/assignments/{assignment}/submit', [SubmissionController::class, 'store'])
        ->middleware('role:student')->name('submissions.store');

    Route::post('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])
        ->middleware('role:teacher,admin')->name('submissions.grade');

    // -------- Results --------
    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
    Route::middleware('role:teacher,admin')->group(function () {
        Route::get('/results/create', [ResultController::class, 'create'])->name('results.create');
        Route::post('/results', [ResultController::class, 'store'])->name('results.store');
    });

    // -------- Messages --------
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [MessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])
        ->middleware('role:teacher,admin')->name('messages.reply');
});

// Fallback to portal
Route::fallback(fn () => redirect()->route('dashboard'));
