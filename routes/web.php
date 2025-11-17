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

// Controladores importados
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\SorteoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;

// Autenticación (sin proteger)
Route::get('/inicio-sesion', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/inicio-sesion', [AuthController::class, 'login'])->name('login');
Route::get('/registrarse', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/registrarse', [AuthController::class, 'register'])->name('register');

// Recuperación de contraseña
Route::get('/recuperar-contrasena', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/recuperar-contrasena', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/restablecer-contrasena/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/restablecer-contrasena', [PasswordResetController::class, 'reset'])->name('password.update');

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Clientes
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/registro', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/clientes/registro', [ClienteController::class, 'store'])->name('clientes.store');

    // Sorteos
    Route::get('/sorteos', [SorteoController::class, 'index'])->name('sorteos.index');
    Route::post('/sorteos', [SorteoController::class, 'store'])->name('sorteos.store');

    // Usuarios
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{usuario}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{usuario}', [UserController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{usuario}', [UserController::class, 'destroy'])->name('usuarios.destroy');

    // Ventas
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');

    // Logout
    Route::post('/salir', [AuthController::class, 'logout'])->name('logout');
});
