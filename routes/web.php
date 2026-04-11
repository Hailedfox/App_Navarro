<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http; // Agregado para que no falle el Http::get de Principal1

// Controladores del Proyecto
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ComercioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\SocialController;


/*
|--------------------------------------------------------------------------
| VISTAS DE TAREAS ANTERIORES
|--------------------------------------------------------------------------
*/
Route::view('/Galeria', '/Galeria/galeria');
Route::view('/Inicio', '/Inicio/inicio');
Route::view('/Mis metas', '/Mis metas/metas');
Route::view('/Mis pasatiempos', '/Mis pasatiempos/pasatiempo');
Route::view('/Quien soy', '/Quien soy/quien-soy');
Route::view('/Prueba', '/Prueba/prueba');

/*
|--------------------------------------------------------------------------
| RUTA DE BIENVENIDA (CON APIS)
|--------------------------------------------------------------------------
*/
Route::get('/', [ApiController::class, 'index'])->name('inicio');

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN (LOGIN, LOGOUT, GOOGLE)
|--------------------------------------------------------------------------
*/
Route::view('/Sesion', 'Proyecto.Insesion.sesion')->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas de Google (Socialite)
Route::get('/login-google', [SocialController::class, 'redirect'])->name('google.login');
Route::get('/google-callback', [SocialController::class, 'callback']);

/*
|--------------------------------------------------------------------------
| REGISTRO PÚBLICO
|--------------------------------------------------------------------------
*/
Route::get('/usuarios/crear', function () {
    return view('Proyecto.Usuarios.Formulario2');
})->name('usuarios.create');
Route::post('/guardar_usuario', [UsuarioController::class, 'store'])->name('usuarios.store');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (REQUIEREN INICIAR SESIÓN)
|--------------------------------------------------------------------------
*/
Route::middleware([\App\Http\Middleware\CheckApiToken::class])->group(function () {

    // Panel Principal (Dejamos la versión que consulta a tu API de productos)
    Route::get('/Principal1', function () {
        // 1. Le pedimos los productos a tu API del puerto 8000
        $response = Http::get('http://127.0.0.1:8000/api/productos');
        
        // 2. Extraemos la lista de productos (tu API los manda dentro de "data")
        $productos = $response->json()['data'] ?? [];

        // 3. Se los mandamos a tu vista principal
        return view('Proyecto.Principal.principal1', compact('productos'));
    })->name('principal');
    
    Route::view('/Perfil', 'Proyecto.Usuarios.Perfil')->name('perfil');

    /* --- PRODUCTOS CRUD --- */
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/guardar_producto', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/productos/{id}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');

    /* --- COMERCIOS CRUD --- */
    Route::get('/comercios', [ComercioController::class, 'index'])->name('comercios.index');
    Route::get('/comercios/crear', [ComercioController::class, 'create'])->name('comercios.create');
    Route::post('/guardar_comercio', [ComercioController::class, 'store'])->name('comercios.store');
    Route::get('/comercios/{id}/editar', [ComercioController::class, 'edit'])->name('comercios.edit');
    Route::put('/comercios/{id}', [ComercioController::class, 'update'])->name('comercios.update');
    Route::delete('/comercios/{id}', [ComercioController::class, 'destroy'])->name('comercios.destroy');

    /* --- USUARIOS CRUD --- */
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/{id}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

});

use App\Http\Controllers\CarritoController;

// RUTAS DEL CARRITO DE COMPRAS (Manejo por Sesión)
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::post('/carrito/actualizar', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::get('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::get('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');