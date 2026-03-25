<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validamos los campos de la vista
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Le mandamos la petición a tu API en el puerto 8000
        $response = Http::post('http://127.0.0.1:8000/api/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // 3. Si tu API responde con éxito (status 200)
        if ($response->successful()) {
            $data = $response->json();

            // Guardamos el token y el usuario en la sesión de Laravel
            Session::put('api_token', $data['token']);
            Session::put('usuario', $data['usuario']);

            // Redirigimos a tu panel principal
            return redirect('/Principal1')->with('success', 'Bienvenido al sistema');
        }

        // Si la API dice "Credenciales incorrectas" o "No autorizado" (401 o 403)
        $errorApi = $response->json('error') ?? 'Error de conexión con la API.';
        return back()->with('error', $errorApi);
    }

    public function logout(Request $request)
    {
        // Opcional: Avisarle a la API que cierre sesión (si tuvieras esa ruta)
        if (Session::has('api_token')) {
            Http::withToken(Session::get('api_token'))->post('http://127.0.0.1:8000/api/logout');
        }

        // Borramos todo rastro del usuario en el cliente
        Session::flush();

        return redirect('/Sesion');
    }
}