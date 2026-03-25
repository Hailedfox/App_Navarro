<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;

class CheckApiToken
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Si no hay token, lo mandamos al login
        if (!Session::has('api_token')) {
            return redirect('/Sesion')->with('error', 'Debes iniciar sesión primero.');
        }

        // 2. Si el usuario se perdió de la sesión (pero el token existe), 
        // lo recuperamos de la API para que el Nav no se rompa.
        if (!Session::has('usuario')) {
            $response = Http::withToken(Session::get('api_token'))
                            ->get('http://127.0.0.1:8000/api/user'); // O la ruta de perfil de tu API

            if ($response->successful()) {
                Session::put('usuario', $response->json());
            } else {
                // Si el token ya no es válido, cerramos todo
                Session::flush();
                return redirect('/Sesion')->with('error', 'Sesión expirada.');
            }
        }

        return $next($request);
    }
}