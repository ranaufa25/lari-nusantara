<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\ResultController as AdminResultController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ResultController;
use Illuminate\Support\Facades\Route;

/*
| Halaman publik (peserta)
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/daftar/{category}', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/daftar', [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/cek-status', [RegistrationController::class, 'check'])->name('registration.check');
Route::post('/cek-status', [RegistrationController::class, 'lookup'])->name('registration.lookup');
Route::post('/cek-status/kontak', [RegistrationController::class, 'lookupByContact'])
    ->middleware('throttle:10,1') // maksimal 10 percobaan per menit
    ->name('registration.lookup.contact');
Route::get('/status/{code}', [RegistrationController::class, 'status'])->name('registration.status');
Route::get('/bayar/{code}', [RegistrationController::class, 'payment'])->name('registration.payment');
Route::post('/bayar/{code}', [RegistrationController::class, 'pay'])->name('registration.pay');
Route::get('/hasil', [ResultController::class, 'index'])->name('results');

// Login peserta dengan Google (opsional)
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/keluar', [GoogleAuthController::class, 'logout'])->name('participant.logout');
Route::get('/pendaftaranku', [RegistrationController::class, 'mine'])->name('my.registrations');

/*
| Panel admin (panitia)
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.attempt');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/peserta', [AdminRegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/peserta/lepas-slot', [AdminRegistrationController::class, 'releaseOverdue'])->name('registrations.release');
    Route::get('/peserta/export', [AdminRegistrationController::class, 'export'])->name('registrations.export');
    Route::get('/peserta/{registration}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
    Route::post('/peserta/{registration}/batal', [AdminRegistrationController::class, 'cancel'])->name('registrations.cancel');

    Route::post('/pembayaran/{payment}/setujui', [AdminRegistrationController::class, 'approve'])->name('payments.approve');
    Route::post('/pembayaran/{payment}/tolak', [AdminRegistrationController::class, 'reject'])->name('payments.reject');
    Route::get('/pembayaran/{payment}/bukti', [AdminRegistrationController::class, 'proof'])->name('payments.proof');

    Route::get('/hasil', [AdminResultController::class, 'index'])->name('results.index');
    Route::post('/hasil', [AdminResultController::class, 'store'])->name('results.store');
});
