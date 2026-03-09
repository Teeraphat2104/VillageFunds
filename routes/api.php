<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DividendController;
use App\Http\Controllers\ReportController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Village Savings System API Routes
Route::apiResource('members', MemberController::class);
Route::apiResource('savings', SavingController::class);
Route::apiResource('loans', LoanController::class);

// Phase 2: Dividends
Route::post('dividends/calculate', [DividendController::class, 'calculate']);
Route::get('dividends', [DividendController::class, 'index']);

// Phase 3: Reports
Route::get('reports/dashboard', [ReportController::class, 'dashboard']);
