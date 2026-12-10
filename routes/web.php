<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'login'])->name('login');
Route::post('/login', [PageController::class, 'prosesLogin'])->name('login.proses');
Route::get('/logout', [PageController::class, 'logout'])->name('logout');

Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');

Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');
Route::post('/pengelolaan', [PageController::class, 'store'])->name('pengelolaan.store');
Route::put('/pengelolaan/{id}', [PageController::class, 'update'])->name('pengelolaan.update');
Route::delete('/pengelolaan/{id}', [PageController::class, 'destroy'])->name('pengelolaan.destroy');
Route::post('/pengelolaan-reset', [PageController::class, 'reset'])->name('pengelolaan.reset');
