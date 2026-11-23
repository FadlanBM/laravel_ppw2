<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\MencobaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Pengalihan halaman utama ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/gallery', [\App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.index');
Route::resource('gallery', \App\Http\Controllers\GalleryController::class)->except(['index', 'show'])->middleware(['auth', 'admin']);
Route::post('/books/{buku}/cover', [\App\Http\Controllers\BooksCatalogController::class, 'cover'])->middleware(['auth', 'admin'])->name('books.cover');
Route::get('/list-buku', [\App\Http\Controllers\BooksCatalogController::class, 'index'])->name('books.catalog');
Route::get('/detail-buku/{title}', [\App\Http\Controllers\BooksCatalogController::class, 'show'])->name('galeri.buku');

// Pertemuan 5: Controller & Migration
Route::get('/coba', [MencobaController::class, 'boomesport']);
Route::resource('/post', PostController::class);

// Pertemuan 1: Route dan View Sederhana
Route::get('/about', function () {
    return view('about');
})->name('about');

// Rute Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Pertemuan 13: Login SSO Google (Laravel Socialite)
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rute Terproteksi Middleware 'auth' (Dapat diakses oleh level 'admin' dan 'user' - View Only untuk User)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca');

    // Modul Data Buku: Tampilan katalog, pencarian, dan detail dapat dilihat oleh semua pengguna
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
    Route::get('/buku/{id}', [BukuController::class, 'show'])->whereNumber('id')->name('buku.show');
});

// Rute Terproteksi Middleware 'admin' (Hanya dapat diakses oleh pengguna level 'admin')
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);

    // Operasi Perubahan Data Buku (Tambah, Edit, Hapus): Khusus Admin
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->whereNumber('id')->name('buku.edit');
    Route::post('/buku/update/{id}', [BukuController::class, 'update'])->whereNumber('id')->name('buku.update');
    Route::post('/buku/delete/{id}', [BukuController::class, 'destroy'])->whereNumber('id')->name('buku.destroy');
});
