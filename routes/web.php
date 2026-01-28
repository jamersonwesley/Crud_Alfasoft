<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
Route::get('/', function () {
    return view('welcome');
});
Route::middleware('auth')->group(function () {
Route::resource('contact', ContactController::class);
});
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
Route::get('/contact1',[ContactController::class, 'index']);