<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
});

Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});

Route::get('/mahasiswa', function () {
    return 'Halo Mahasiswa';
})->name('mahasiswa.show');

Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: ' . $param1;
});

Route::get('/nim/{param1?}', function ($param1 = '') {
    return 'NIM saya: ' . $param1;
});

Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/matakuliah/show/{param1?}', function ($param1 = '') {
    return 'Anda mengakses matakuliah ' . $param1;
});

Route::get('/matakuliah/{param1}', [MatakuliahController::class, 'show']);

Route::post('/question', [QuestionController::class, 'store'])->name('question.store');

// Halaman yang wajib login (Middleware CheckIsLogin)
Route::group(['middleware' => ['checkislogin']], function () {

    // Halaman khusus role Admin (Middleware CheckRole)
    Route::group(['middleware' => ['checkrole:Admin']], function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Route Group Admin
        Route::prefix('admin')->group(function () {
            Route::resource('pelanggan', PelangganController::class);
            Route::resource('menu', MenuController::class);
            Route::resource('kategori', KategoriController::class);
            Route::resource('kurir', KurirController::class);
            Route::resource('user', UserController::class);
            Route::get('/pesanan', [AdminController::class, 'index']);
            Route::get('/laporan', [AdminController::class, 'index']);
            Route::get('/pengaturan', [AdminController::class, 'index']);
        });
    });

});

// Halaman Publik / Guest
Route::get('/', [GuestController::class, 'home'])->name('home');
Route::get('/guest', [GuestController::class, 'home'])->name('guest.home');

// Authentication (Login, Register, Lupa Password, Logout)
Route::get('/auth', [AuthController::class, 'index'])->name('auth.index');
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('auth.login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login dengan Google (Socialite)
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');