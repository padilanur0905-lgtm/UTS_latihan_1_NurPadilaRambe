<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- Public Routes ---
Route::get('/', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/gallery', function () { return view('gallery'); })->name('gallery');

// --- Authentication Routes ---
Route::controller(LoginController::class)->group(function () {
    // User yang sudah login tidak bisa ke halaman login lagi (middleware guest)
    Route::get('login', 'showLoginForm')->name('login')->middleware('guest');
    Route::post('login', 'loginUser'); 
    
    // Logout ditaruh di sini, diproteksi middleware auth
    Route::post('logout', 'logout')->name('logout')->middleware('auth');
});

// --- Protected Routes (Harus Login) ---
Route::middleware('auth')->group(function () {


    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

        Route::resource('users', UserController::class);
        Route::resource('products', ProductController::class); 
    });


    // Management User
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
        
    });