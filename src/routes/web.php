<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DrinkController;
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

// Drink routes
Route::get('/drinks', [DrinkController::class, 'list']);
Route::get('/drinks/create', [DrinkController::class, 'create']);
Route::post('/drinks/put', [DrinkController::class, 'put']);
Route::get('/drinks/update/{drink}', [DrinkController::class, 'update']);
Route::post('/drinks/patch/{drink}', [DrinkController::class, 'patch']);
Route::post('/drinks/delete/{drink}', [DrinkController::class, 'delete']);

// Category routes
Route::get('/categories', [CategoryController::class, 'list']);
Route::get('/categories/create', [CategoryController::class, 'create']);
Route::post('/categories/put', [CategoryController::class, 'put']);
Route::get('/categories/update/{category}', [CategoryController::class, 'update']);
Route::post('/categories/patch/{category}', [CategoryController::class, 'patch']);
Route::post('/categories/delete/{category}', [CategoryController::class, 'delete']);

// Auth routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/auth', [AuthController::class, 'authenticate']);
Route::get('/logout', [AuthController::class, 'logout']);