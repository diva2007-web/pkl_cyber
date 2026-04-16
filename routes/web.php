<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KategoriController;
use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ================== Public Route ==================
Route::get('/', function () {
    $beritas = Berita::with('kategori')->latest()->take(5)->get();
    $galeris = Galeri::latest()->take(8)->get();
    return view('welcome', compact('beritas', 'galeris'));
})->name('home');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('user.berita.show');
Route::get('/galeri', [GaleriController::class, 'userIndex'])->name('user.galeri.index');
Route::get('/contact', [ContactController::class, 'create'])->name('user.contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('user.contact.store');
Route::get('/tentang', function () {
    return view('user.about');
})->name('user.tentang');

// ================== Auth Routes ==================
// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

//berita user
Route::get('/berita', [\App\Http\Controllers\BeritaController::class, 'publicIndex'])->name('user.berita.index');

// Register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// ================== Admin Routes ==================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
        Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

        Route::resources([
            'kategori' => KategoriController::class,
            'galeri'   => GaleriController::class,
        ]);
        Route::resource('berita', BeritaController::class)->parameters([
            'berita' => 'berita',
        ]);

    });
