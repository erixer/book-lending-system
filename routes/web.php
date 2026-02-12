<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('student.dashboard');
        }
    })->name('dashboard');

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Users Management
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy'); // Added delete capability

        // Books Management
        Route::resource('books', BookController::class);
        
        // Loans Management (Approvals)
        Route::get('/loans/create', [LoanController::class, 'adminCreate'])->name('loans.create');
        Route::post('/loans', [LoanController::class, 'adminStore'])->name('loans.store');
        Route::get('/loans', [LoanController::class, 'adminIndex'])->name('loans.index');
        Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
        Route::post('/loans/{loan}/return', [LoanController::class, 'markReturned'])->name('loans.return');
        
        // Activity Logs
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs.index');
    });

    // Student Routes
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [BookController::class, 'studentIndex'])->name('dashboard'); // Using studentIndex for clarity
        
        // Loans
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::get('/my-loans', [LoanController::class, 'myLoans'])->name('loans.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
