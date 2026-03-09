<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DividendController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SlipController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Apply auth:sanctum middleware to all routes
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Members: Everyone can index/show (filtered in controller)
    Route::middleware(['role:admin|treasurer|committee|member'])->group(function () {
        Route::get('members', [MemberController::class, 'index']);
        Route::get('members/{member}', [MemberController::class, 'show']);
    });
    
    // Members Management: Staff only
    Route::middleware(['role:admin|treasurer|committee'])->group(function () {
        Route::post('members', [MemberController::class, 'store']);
        Route::put('members/{member}', [MemberController::class, 'update']);
        Route::delete('members/{member}', [MemberController::class, 'destroy']);
    });

    // Savings: Everyone can view history
    Route::middleware(['role:admin|treasurer|member'])->group(function () {
        Route::get('savings', [SavingController::class, 'index']);
        Route::get('savings/{saving}', [SavingController::class, 'show']);
    });
    
    // Savings Record: Staff only
    Route::middleware(['role:admin|treasurer'])->group(function () {
        Route::post('savings', [SavingController::class, 'store']);
    });

    // Loans: Everyone can view status
    Route::middleware(['role:admin|committee|member'])->group(function () {
        Route::get('loans', [LoanController::class, 'index']);
        Route::get('loans/{loan}', [LoanController::class, 'show']);
    });
    
    // Loans Management: Staff only
    Route::middleware(['role:admin|committee'])->group(function () {
        Route::post('loans', [LoanController::class, 'store']);
    });

    // Slips & Dividends
    Route::middleware(['role:admin|treasurer|committee'])->group(function () {
        Route::get('slips', [SlipController::class, 'index']);
        Route::post('slips/{id}/verify', [SlipController::class, 'verify']);
    });
    
    // Any authenticated user can upload a slip (Members)
    Route::post('slips', [SlipController::class, 'store']);

    // Admin Only
    Route::middleware(['role:admin'])->group(function () {
        Route::post('dividends/calculate', [DividendController::class, 'calculate']);
        Route::get('dividends', [DividendController::class, 'index']);
    });

    // Reports: Admin, Treasurer, Committee
    Route::middleware(['role:admin|treasurer|committee'])->group(function () {
        Route::get('reports/dashboard', [ReportController::class, 'dashboard']);
    });
});
