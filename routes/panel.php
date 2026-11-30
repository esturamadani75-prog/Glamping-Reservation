<?php

// [Anggota 4] Route panel Staff (staff + admin) dan Admin (khusus admin)

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Staff\ArticleController;
use App\Http\Controllers\Staff\CancellationController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\GlampingUnitController;
use App\Http\Controllers\Staff\TransactionController;
use Illuminate\Support\Facades\Route;

// ---------- STAFF (admin juga boleh: "seluruh fitur staff") ----------
Route::middleware(['auth', 'role:staff,admin'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{booking:booking_code}', [TransactionController::class, 'show'])->name('transaksi.show');
    Route::patch('/transaksi/{booking:booking_code}/selesai', [TransactionController::class, 'complete'])->name('transaksi.complete');

    Route::get('/pembatalan', [CancellationController::class, 'index'])->name('pembatalan.index');
    Route::patch('/pembatalan/{cancellation}', [CancellationController::class, 'process'])->name('pembatalan.process');

    Route::resource('artikel', ArticleController::class)->except('show');
    Route::resource('unit', GlampingUnitController::class)->except('show');
});

// ---------- ADMIN ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('akun', UserController::class)->except('show');
    Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');
});
