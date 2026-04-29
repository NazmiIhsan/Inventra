<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReqController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('customer.dashboard');;

Route::post('/home', [HomeController::class, 'store'])
    ->middleware('auth')
    ->name('request.store');

Route::get('/my-request', [HomeController::class, 'myRequest'])
    ->middleware('auth')
    ->name('my.request');

Route::get('/app-request', [ReqController::class, 'index'])
    ->middleware('auth')
    ->name('app.request');

Route::post('/app-request-change', [ReqController::class, 'changeRequest'])
    ->middleware('auth')
    ->name('app.changerequest');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('products', ProductController::class);
    Route::resource('dashboard', DashboardController::class);
    Route::resource('stock', StockController::class);
    Route::resource('staff', StaffController::class);
    // Route::resource('home', HomeController::class);
});




require __DIR__ . '/auth.php';
