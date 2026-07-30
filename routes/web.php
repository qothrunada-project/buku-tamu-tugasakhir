<?php

use Illuminate\Support\Facades\Route;
use Mews\Captcha\Facades\Captcha;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
// use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\PejabatController;
use App\Http\Controllers\TujuanKunjunganController;
use App\Http\Controllers\frontendController;
use App\Http\Controllers\FormTamuController;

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

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('frontend.index');
});
Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda')->middleware('auth');

Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login');
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

// Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.forgot');
// Route::post('/forgot-password', [ForgotPasswordController::class, 'checkUsername'])->name('password.check');

// Route::get('/reset-password/{username}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
// Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');


// Route::get('backend/user', [UserController::class, 'index'])->name('backend.user')->middleware('auth');
// Route::resource('backend/user', UserController::class)->middleware('auth');
// Super Admin -> akses penuh
Route::middleware(['auth', 'role:0'])->group(function () {
    Route::resource('backend/user', UserController::class);
});

// Petugas -> hanya bisa kelola tamu
Route::middleware(['auth', 'role:1'])->group(function () {
    Route::resource('tamu', TamuController::class);
});
// Route::resource('backend/user', UserController::class, ['as' => 'backend'])-> middleware('auth');

Route::get('backend/tamu', [TamuController::class, 'index'])->name('tamu.index');
Route::resource('backend/tamu', TamuController::class);

// Laporan Tamu
Route::get('backend/laporan', [LaporanController::class, 'index'])->name('laporan.index')->middleware('auth');
Route::get('backend/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak')->middleware('auth');

Route::get('/beranda', [FrontendController::class, 'index'])->name('frontend.index');
Route::get('/formtamu', [FormTamuController::class, 'create'])->name('formtamu.create');
Route::post('/formtamu', [FormTamuController::class, 'store'])->name('formtamu.store');
Route::post('/feedback', [TamuController::class, 'storeFeedback'])->name('feedback.store');

//route tambahan untuk TA (Menu Tujuan dan Pejabat)
Route::get('backend/pejabat', [PejabatController::class, 'index'])->name('pejabat.index')->middleware('auth');
Route::resource('backend/pejabat', PejabatController::class)->middleware('auth');
Route::resource('backend/tujuan', TujuanKunjunganController::class)->middleware('auth');

// Route::get(
//     'backend/tujuan',
//     [TujuanKunjunganController::class, 'index'])->name('tujuan.index')->middleware('auth');
Route::get('backend/tujuan',[TujuanKunjunganController::class, 'index'])->name('tujuan.index')->middleware('auth');

Route::get('/bukti-kunjungan/{id}', [FormTamuController::class, 'buktiKunjungan'])->name('bukti_kunjungan');
// Route::get('/feedback/{id}', [FormTamuController::class, 'formFeedback'])->name('feedback.form');