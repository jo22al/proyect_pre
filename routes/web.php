<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación en español
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;

Route::get('/inicio-sesion', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/inicio-sesion', [AuthController::class, 'login'])->name('login');

Route::get('/registrarse', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/registrarse', [AuthController::class, 'register'])->name('register');

Route::post('/salir', [AuthController::class, 'logout'])->name('logout');

// Recuperación de contraseña
Route::get('/recuperar-contrasena', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/recuperar-contrasena', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/restablecer-contrasena/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/restablecer-contrasena', [PasswordResetController::class, 'reset'])->name('password.update');
