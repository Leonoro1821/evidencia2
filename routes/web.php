<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;

Route::get('/', function(){ return view('home'); })->name('home');

Route::get('/search', [OrderController::class, 'publicSearch'])->name('public.search');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('orders', OrderController::class);

    Route::post('orders/{order}/change-status', [OrderController::class, 'changeStatus'])->name('orders.changeStatus');
    Route::get('orders-archived', [OrderController::class, 'archived'])->name('orders.archived');
    Route::post('orders/{id}/restore', [OrderController::class, 'restore'])->name('orders.restore');
});