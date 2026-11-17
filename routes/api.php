<?php

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\MedicineController as AdminMedicineController;
use App\Http\Controllers\Api\Admin\PharmacyController as AdminPharmacyController;
use App\Http\Controllers\Api\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Pharmacy\DutyPeriodController;
use App\Http\Controllers\Api\Pharmacy\ProfileController;
use App\Http\Controllers\Api\Pharmacy\StockController;
use App\Http\Controllers\Api\Pharmacy\StockHistoryController;
use App\Http\Controllers\Api\Public\MedicineController;
use App\Http\Controllers\Api\Public\PharmacyController;
use App\Http\Controllers\Api\Public\ReportController as PublicReportController;
use App\Http\Controllers\Api\Public\SearchController;
use Illuminate\Support\Facades\Route;

// ---------- Public (sans connexion) ----------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/search', [SearchController::class, 'search']);
Route::get('/medicines', [SearchController::class, 'medicines']);
Route::get('/medicines/{medicine}', [MedicineController::class, 'show']);
Route::get('/medicines/{medicine}/availability', [MedicineController::class, 'availability']);
Route::get('/pharmacies', [SearchController::class, 'pharmacies']);
Route::get('/pharmacies/{pharmacy}', [PharmacyController::class, 'show']);

// Signaler une information fausse (accessible même sans compte)
Route::post('/reports', [PublicReportController::class, 'store']);

// ---------- Connecté ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Espace pharmacie
    Route::middleware('role:pharmacy')->prefix('pharmacy')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::get('/stock-history', [StockHistoryController::class, 'index']);
        Route::apiResource('stocks', StockController::class)->except(['show']);

        // Périodes de garde
        Route::get('/duty-periods', [DutyPeriodController::class, 'index']);
        Route::post('/duty-periods', [DutyPeriodController::class, 'store']);
        Route::delete('/duty-periods/{dutyPeriod}', [DutyPeriodController::class, 'destroy']);
    });

    // Espace admin
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::get('/pharmacies', [AdminPharmacyController::class, 'index']);
        Route::patch('/pharmacies/{pharmacy}/approve', [AdminPharmacyController::class, 'approve']);
        Route::patch('/pharmacies/{pharmacy}/suspend', [AdminPharmacyController::class, 'suspend']);

        Route::get('/reports', [AdminReportController::class, 'index']);
        Route::patch('/reports/{report}/resolve', [AdminReportController::class, 'resolve']);

        Route::post('/medicines', [AdminMedicineController::class, 'store']);
        Route::put('/medicines/{medicine}', [AdminMedicineController::class, 'update']);
        Route::delete('/medicines/{medicine}', [AdminMedicineController::class, 'destroy']);
    });
});
