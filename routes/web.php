<?php

use App\Http\Controllers\ServisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ServisController::class, 'index'])->name('home');
Route::get('/developer/{nama}', [ServisController::class, 'developer'])->name('developer.show');
