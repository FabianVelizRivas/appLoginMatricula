<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/login/google', [App\Http\Controllers\HomeController::class, "redirectToGoogle"]);

Route::get('/login/google/callback', [App\Http\Controllers\Auth\HomeController::class, "handleGoogleCallback"]);

Route::middleware(["auth"])->get("/dashboard", function(){
    return view("home");
});

use App\Http\Controllers\Auth\LoginController;
use Laravel\Socialite\Facades\Socialite;

// Ruta que redirige a Google
Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});

// Ruta de retorno (Callback) donde Google devuelve los datos del usuario
Route::get('/auth/google/callback', [LoginController::class, 'handleGoogleCallback']);


