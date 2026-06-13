<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanggananController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::view('/event', 'event')->name('event');
Route::view('/galeri', 'galeri')->name('galeri');
Route::get('/langganan', [LanggananController::class, 'index'])->name('langganan');
Route::view('/contact', 'contact')->name('contact');
Route::view('/about', 'about')->name('about');

Route::get('/reservasi', [ReservasiController::class, 'create'])->name('reservasi');

Route::middleware('auth')->group(function () {
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

    Route::post('/langganan', [LanggananController::class, 'store'])->name('langganan.store');

    Route::middleware([\App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->group(function () {
        Route::get('/menu', [MenuController::class, 'adminIndex'])->name('admin.menu.index');
        Route::get('/menu/create', [MenuController::class, 'create'])->name('admin.menu.create');
        Route::post('/menu', [MenuController::class, 'store'])->name('admin.menu.store');
        Route::get('/menu/{menu}/edit', [MenuController::class, 'edit'])->name('admin.menu.edit');
        Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('admin.menu.update');
        Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])->name('admin.menu.destroy');
    });
});

require __DIR__.'/auth.php';
