<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;

Route::get('/', [DashboardController::class, 'index']);
Route::get('/profile', [ProfilController::class, 'index']);
