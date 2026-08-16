<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WargaController;
use App\Models\WasteCategory;

Route::get('/', function () {
    $categories = WasteCategory::orderBy('name', 'asc')->get();
    return view('landing', compact('categories'));
})->name('landing');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    
    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/warga', [AdminController::class, 'wargaStore'])->name('warga.store');
        Route::put('/warga/{id}', [AdminController::class, 'wargaUpdate'])->name('warga.update');
        Route::delete('/warga/{id}', [AdminController::class, 'wargaDestroy'])->name('warga.destroy');
        Route::post('/waste', [AdminController::class, 'wasteStore'])->name('waste.store');
        Route::put('/waste/{id}', [AdminController::class, 'wasteUpdate'])->name('waste.update');
        Route::delete('/waste/{id}', [AdminController::class, 'wasteDestroy'])->name('waste.destroy');
        Route::post('/deposit', [AdminController::class, 'depositStore'])->name('deposit.store');
        Route::post('/withdrawal', [AdminController::class, 'withdrawalStore'])->name('withdrawal.store');
        Route::delete('/transaction/{id}', [AdminController::class, 'transactionDestroy'])->name('transaction.destroy');
        Route::put('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
        Route::put('/profile', [AdminController::class, 'profileUpdate'])->name('profile.update');
    });

    // Warga routes
    Route::prefix('warga')->name('warga.')->group(function () {
        Route::get('/dashboard', [WargaController::class, 'dashboard'])->name('dashboard');
        Route::get('/cetak-pdf', [WargaController::class, 'printPdf'])->name('print-pdf');
    });
});
