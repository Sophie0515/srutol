<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public portfolio (anyone can open this)
Route::get('/', [PortfolioController::class, 'index'])->name('home');

// BONUS: visitors send a message (limit: 5 messages per minute)
Route::post('contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Pages for signed-in users
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // Owner only: Manage Projects and Inbox
    Route::middleware('owner')->group(function () {
        Route::get('projects', [ProjectController::class, 'index'])->name('project.index');
        Route::post('projects', [ProjectController::class, 'store'])->name('project.store');
        Route::put('projects/{project}', [ProjectController::class, 'update'])->name('project.update');
        Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');

        // BONUS: private inbox
        Route::get('inbox', [MessageController::class, 'index'])->name('inbox.index');
        Route::patch('inbox/{message}/read', [MessageController::class, 'markAsRead'])->name('inbox.read');
    });
});

require __DIR__.'/settings.php';
