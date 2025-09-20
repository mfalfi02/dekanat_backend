<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman awal dan login
Route::get('/', [DashboardController::class, 'index'])->name('welcome');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Rute yang dilindungi oleh otentikasi
Route::middleware(['auth'])->group(function () {
    // Rute untuk Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'showAdminDashboard'])->name('dashboard.admin');
    });

    // Rute untuk Dosen Dekanat
    Route::middleware(['role:dosen_dekanat'])->group(function () {
        Route::get('/dosen/dashboard', [DashboardController::class, 'showDosenDashboard'])->name('dashboard.dosen');
    });

    // Rute untuk Mahasiswa
    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::get('/mahasiswa/dashboard', [DashboardController::class, 'showMahasiswaDashboard'])->name('dashboard.mahasiswa');
    });

    // Rute Display yang bisa diakses oleh Dosen dan Mahasiswa (Opsional)
    Route::middleware(['role:dosen_dekanat,mahasiswa'])->group(function () {
        Route::get('/display/dashboard', [DashboardController::class, 'showDisplayScreen'])->name('dashboard.display');
    });

    // Rute Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
