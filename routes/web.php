<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;

Route::get('/', [MyController::class, 'home']);
Route::get('/home', [MyController::class, 'home']);
Route::get('/about', [MyController::class, 'about']);
Route::get('/service', [MyController::class, 'service']);
Route::get('/contact', [MyController::class, 'contact']);
Route::get('/register', [MyController::class, 'register']);
Route::get('/login', [MyController::class, 'login']);
Route::post('/contact_data', [MyController::class, 'contact_data']);
Route::post('/register_data', [MyController::class, 'register_data']);
