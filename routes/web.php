<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleTicketController;
use App\Http\Controllers\SaleValidationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Inicio: solo para usuarios con sesión
Route::get('/', function () {
    return view('home');
})->middleware('auth');

// Login y 2FA: solo para usuarios SIN sesión
// permite 5 intentos de login por minuto, 5 verificaciones del código por minuto y 3 reenvíos por minuto.
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/two-factor', [LoginController::class, 'showCode'])->name('two-factor.show');
    Route::post('/two-factor', [LoginController::class, 'verify'])->middleware('throttle:5,1')->name('two-factor.verify');
    Route::post('/two-factor/resend', [LoginController::class, 'resend'])->middleware('throttle:3,1')->name('two-factor.resend');
});

// Todo lo demás: solo para usuarios con sesión
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);

    Route::post('/products/{product}/comprar', [SaleController::class, 'store'])->name('products.buy');

    Route::get('/ventas', [SaleController::class, 'index'])->name('sales.index');
    Route::post('/ventas/{sale}/validar', [SaleValidationController::class, 'approve'])->name('sales.approve');

    Route::get('/ventas/{sale}/ticket', [SaleTicketController::class, 'show'])->name('sales.ticket');
    Route::post('/ventas/{sale}/ticket', [SaleTicketController::class, 'store'])->name('sales.ticket.store');
});

require __DIR__.'/dashboard.php';
