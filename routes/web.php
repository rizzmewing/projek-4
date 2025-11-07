<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route landing page
Route::get('/', function () {
    return view('welcome');
});

// Auth routes (login, register, dll)
Auth::routes();

// Route untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

// Route khusus admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    // Tambahkan route admin lainnya di sini
    Route::get('/test', function() {
    return 'Test Route Berhasil';
});
});
