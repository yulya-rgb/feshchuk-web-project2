<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

// Country routes
Route::get('/countries', [CountryController::class, 'list']);
Route::get('/countries/create', [CountryController::class, 'create']);
Route::post('/countries/put', [CountryController::class, 'put']);
Route::get('/countries/update/{country}', [CountryController::class, 'update']);
Route::post('/countries/patch/{country}', [CountryController::class, 'patch']);
Route::post('/countries/delete/{country}', [CountryController::class, 'delete']);

// Auth routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/auth', [AuthController::class, 'authenticate']);
Route::get('/logout', [AuthController::class, 'logout']);