<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Protected Area (Web Interface)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Members Page (Everyone can view, but members only see themselves)
    Route::get('/view/members', function () {
        return view('members.index');
    })->middleware('role:admin|treasurer|committee|member')->name('web.members');

    // Savings Page (Everyone can view history)
    Route::get('/view/savings', function () {
        return view('savings.index');
    })->middleware('role:admin|treasurer|member')->name('web.savings');

    // Loans Page (Everyone can view status)
    Route::get('/view/loans', function () {
        return view('loans.index');
    })->middleware('role:admin|committee|member')->name('web.loans');

    // Reports Page (Staff Only)
    Route::get('/view/reports', function () {
        return view('reports.index');
    })->middleware('role:admin|treasurer|committee')->name('web.reports');

    // Settings Page (Admin Only)
    Route::get('/view/settings', function () {
        return view('settings.index');
    })->middleware('role:admin')->name('web.settings');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
