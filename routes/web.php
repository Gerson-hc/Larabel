<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\LocalComercial;

// Página principal (antes index.html)
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Catálogo público conectado a MySQL
Route::get('/catalogo', function () {
    $productos = Producto::with(['categoria', 'local.plaza', 'inventario'])
        ->where('activo', 1)
        ->get();
    $categorias = Categoria::all();$locales = LocalComercial::with('plaza')->get();
    return view('catalogo', compact('productos', 'categorias', 'locales'));
})->name('catalogo');

// Rutas públicas de autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
});

// Cierre de sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas protegidas (CRUD de productos e inventario + Reporte PDF)
Route::middleware('auth')->group(function () {
    Route::get('/productos/reporte-pdf', [ProductoController::class, 'reportePdf'])->name('productos.pdf');
    Route::resource('productos', ProductoController::class);
});