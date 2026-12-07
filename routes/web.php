<?php

use App\Http\Controllers\Admin\BeasiswaController as AdminBeasiswaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin diarahkan ke dashboard admin, user biasa ke status pengajuan
Route::get('/statusPengajuan', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return app(ApplicationController::class)->index();
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/beasiswa/{beasiswa}/ajukan', [ApplicationController::class, 'create'])
        ->name('applications.create');

    Route::post('/beasiswa/{beasiswa}/ajukan', [ApplicationController::class, 'store'])
        ->name('applications.store');

    // Unduh berkas pengajuan (hanya admin atau pemilik pengajuan)
    Route::get('/pengajuan/{pengajuan}/berkas', [ApplicationController::class, 'download'])
        ->name('applications.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route khusus admin
Route::middleware(['auth', RoleMiddleware::class.':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/pengajuan/{pengajuan}', [AdminDashboardController::class, 'update'])->name('pengajuan.update');
        Route::get('/beasiswa', [AdminBeasiswaController::class, 'index'])->name('beasiswa.index');
        Route::get('/beasiswa/tambah', [AdminBeasiswaController::class, 'create'])->name('beasiswa.create');
        Route::post('/beasiswa', [AdminBeasiswaController::class, 'store'])->name('beasiswa.store');
        Route::get('/beasiswa/{beasiswa}/edit', [AdminBeasiswaController::class, 'edit'])->name('beasiswa.edit');
        Route::put('/beasiswa/{beasiswa}', [AdminBeasiswaController::class, 'update'])->name('beasiswa.update');
    });

require __DIR__.'/auth.php';