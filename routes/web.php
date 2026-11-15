<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/persetujuan', [ApprovalController::class, 'index'])->name('persetujuan');

    Route::get('/inventaris', [InventoryController::class, 'index'])->name('inventaris');
    Route::get('/inventaris/pdf', [InventoryController::class, 'pdf'])->name('inventaris.pdf');
    Route::post('/inventaris', [InventoryController::class, 'store'])->name('inventaris.store');
    Route::put('/inventaris/{item}', [InventoryController::class, 'update'])->name('inventaris.update');
    Route::delete('/inventaris/{item}', [InventoryController::class, 'destroy'])->name('inventaris.destroy');

    Route::get('/log-transaksi', [InventoryController::class, 'log'])->name('log');
    Route::post('/log-transaksi', [InventoryController::class, 'storeLog'])->name('log.store');

    Route::get('/peminjaman-ruangan', [LetterController::class, 'index'])->name('surat');
    Route::post('/peminjaman-ruangan', [LetterController::class, 'store'])->name('surat.store');
    Route::patch('/peminjaman-ruangan/{letter}/status', [LetterController::class, 'status'])->name('surat.status');
    Route::get('/peminjaman-ruangan/{letter}/pdf', [LetterController::class, 'pdf'])->name('surat.pdf');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('/profil/anggota', [ProfileController::class, 'storeMember'])->name('profil.anggota.store');
    Route::delete('/profil/anggota/{user}', [ProfileController::class, 'destroyMember'])->name('profil.anggota.destroy');
});
