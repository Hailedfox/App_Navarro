<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí solo van rutas que devuelven datos crudos (JSON), no vistas.
| Las vistas de tu proyecto (Comercios, Usuarios, etc.) ya están en web.php
|
*/

// Ruta de prueba para verificar que el proxy 8080 está vivo
Route::get('/test', function() {
    return response()->json(['mensaje' => 'El proxy 8080 está vivo']);
});