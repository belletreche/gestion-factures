<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? to_route('dashboard')
        : to_route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('courriers', CourrierController::class)->only(['index', 'show'])->whereNumber('courrier');
    Route::resource('suppliers', SupplierController::class)->only(['index', 'show'])->whereNumber('supplier');
    Route::resource('invoices', InvoiceController::class)->only(['index', 'show'])->whereNumber('invoice');

    Route::middleware('role:ROLE_ADMIN,ROLE_FACTURE')->group(function () {
        Route::resource('courriers', CourrierController::class)->except(['index', 'show']);
        Route::resource('suppliers', SupplierController::class)->except(['index', 'show']);
        Route::resource('invoices', InvoiceController::class)->except(['index', 'show']);
    });

    Route::middleware('role:ROLE_ADMIN,ROLE_FACTURE,ROLE_SECRETAIRE')->group(function () {
        Route::post('/invoices/{invoice}/scan', [InvoiceController::class, 'uploadScan'])->name('invoices.scan');
        Route::post('/courriers/{courrier}/scan', [CourrierController::class, 'uploadScan'])->name('courriers.scan');
    });

    Route::middleware('role:ROLE_ADMIN')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
