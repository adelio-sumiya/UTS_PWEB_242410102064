<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// main
Route::get('/', [PageController::class, 'showLogin']); 
Route::get('/login', [PageController::class, 'showLogin'])->name('login'); 
Route::get('/dashboard', [PageController::class, 'showDashboard']);
Route::get('/pengelolaan', [PageController::class, 'showPengelolaan']);
Route::get('/profile', [PageController::class, 'showProfile']);

//login
Route::post('/login-handler', [PageController::class, 'handleLogin']);

//tambah tambah
Route::get('/tambah-buku', [PageController::class, 'showTambahForm']);
Route::post('/tambah-buku-handler', [PageController::class, 'handleTambahBuku']);