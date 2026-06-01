<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PerfilController;

// Redirección inicial
Route::get('/', function () { 
    return redirect('/login'); 
});

// Autenticación pública (RF-25)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RUTAS DEL SISTEMA (Protección simulada en sesión RF-28) ---
Route::middleware([])->group(function () {

    // Catálogo y Ficha Técnica (Accesible por ambos roles con interfaces adaptativas RF-45)
    Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');
    Route::get('/libros/{id}', [LibroController::class, 'show'])->name('libros.show');

    // 4.3 y 4.4 Gestión Exclusiva del Administrador (RF-29 - Bloqueado para usuario normal)
    Route::get('/admin/generos', [GeneroController::class, 'index'])->name('generos.index');
    Route::get('/admin/generos/crear', [GeneroController::class, 'create'])->name('generos.create');
    Route::post('/admin/generos/guardar', [GeneroController::class, 'store'])->name('generos.store');
    Route::get('/admin/generos/{id}/editar', [GeneroController::class, 'edit'])->name('generos.edit');
    Route::post('/admin/generos/{id}/actualizar', [GeneroController::class, 'update'])->name('generos.update');
    Route::post('/admin/generos/{id}/eliminar', [GeneroController::class, 'destroy'])->name('generos.destroy');

    Route::get('/admin/libros/crear', [LibroController::class, 'create'])->name('libros.create');
    Route::post('/admin/libros/guardar', [LibroController::class, 'store'])->name('libros.store');
    Route::get('/admin/libros/{id}/editar', [LibroController::class, 'edit'])->name('libros.edit');
    Route::post('/admin/libros/{id}/actualizar', [LibroController::class, 'update'])->name('libros.update');
    Route::post('/admin/libros/{id}/eliminar', [LibroController::class, 'destroy'])->name('libros.destroy');

    // 4.7 Carrito de Compras Exclusivo del Usuario Registrado (RF-30 / RF-38 - Bloqueado para Admin)
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'add'])->name('carrito.add');
    Route::post('/carrito/eliminar/{id}', [CarritoController::class, 'remove'])->name('carrito.remove');
    Route::post('/carrito/vaciar', [CarritoController::class, 'clear'])->name('carrito.clear');
    Route::post('/carrito/procesar', [CarritoController::class, 'procesar'])->name('carrito.procesar'); // <-- RUTA DE COMPRA INCLUIDA

    // 4.6 Perfil de Usuario (RF-32)
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::post('/perfil/actualizar-nombre', [PerfilController::class, 'updateName'])->name('perfil.updateName');
    Route::post('/perfil/actualizar-password', [PerfilController::class, 'updatePassword'])->name('perfil.updatePassword');
});