<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


/*
|--------------------------------------------------------------------------
| Login Jemaat / Users
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');


/*
|--------------------------------------------------------------------------
| Login Admin
|--------------------------------------------------------------------------
*/

Route::get('/login/admin', [AuthenticatedSessionController::class, 'createAdmin'])
    ->name('admin.login');

Route::post('/login/admin', [AuthenticatedSessionController::class, 'storeAdmin'])
    ->name('admin.login.store');


/*
|--------------------------------------------------------------------------
| Dashboard Jemaat / Users
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Routes Sumbangan
|--------------------------------------------------------------------------
*/

Route::get('/infaq', [DonationController::class, 'create'])
    ->name('donations.create');

Route::post('/infaq', [DonationController::class, 'store'])
    ->name('donations.store');

Route::get('/kwitansi/{donation}', [DonationController::class, 'receipt'])
    ->middleware('signed')
    ->name('donations.receipt');


/*
|--------------------------------------------------------------------------
| Routes User yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Routes Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', [DonationController::class, 'adminDashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/rekap-infaq/export', [DonationController::class, 'exportMonthlyRecap'])
        ->name('admin.donations.recap.export');

    Route::delete('/admin/rekap-infaq/reset', [DonationController::class, 'resetMonthlyDonations'])
        ->name('admin.donations.recap.reset');

    Route::redirect('/admin/sumbangan', '/admin/infaq');

    // Daftar infaq
    Route::get('/admin/infaq', [DonationController::class, 'index'])
        ->name('donations.index');

    // Detail infaq
    Route::get('/admin/infaq/{donation}', [DonationController::class, 'show'])
        ->name('donations.show');

    // Update status infaq
    Route::patch('/admin/infaq/{donation}/status', [DonationController::class, 'updateStatus'])
        ->name('donations.updateStatus');

    Route::delete('/admin/infaq/{donation}', [DonationController::class, 'destroy'])
        ->name('donations.destroy');

    Route::post('/admin/infaq/{donation}/receipt', [DonationController::class, 'sendReceipt'])
        ->name('donations.sendReceipt');
});


/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Authentication Routes Tambahan
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';