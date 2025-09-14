<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\CarController as WebCarController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Public Web Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cars', [WebCarController::class, 'index'])->name('cars.index');
Route::get('/cars/{id}', [WebCarController::class, 'show'])->name('cars.show');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/search', [WebCarController::class, 'search'])->name('cars.search');

// Auth Web Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Web Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Car Management
    Route::get('/cars/create', [WebCarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [WebCarController::class, 'store'])->name('cars.store');
    Route::get('/cars/{id}/edit', [WebCarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{id}', [WebCarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{id}', [WebCarController::class, 'destroy'])->name('cars.destroy');
    Route::get('/my-cars', [WebCarController::class, 'myCars'])->name('cars.my');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});