<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProxyService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http; 

class UsuarioController extends Controller
{
    protected $proxy;

    public function __construct(ProxyService $proxy)
    {
        $this->proxy = $proxy;
    }

    public function index()
    {
        $res = $this->proxy->get('usuarios');
        $usuarios = $res['data'] ?? []; 
        
        return view('Proyecto.Usuarios.index3', compact('usuarios'));
    }

    public function edit($id)
    {
        $res = $this->proxy->get("usuarios/$id");
        $usuario = $res['data'] ?? null;

        return view('Proyecto.Usuarios.Formulario2', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validamos lo básico
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        // 2. Preparamos la petición con el Token
        $http = Http::withToken(session('api_token'))->acceptJson();

        // 3. Si hay foto, la adjuntamos (esto obliga a enviar como POST)
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $http = $http->attach(
                'foto', 
                file_get_contents($foto->getPathname()), 
                $foto->getClientOriginalName()
            );
        }

        // 4. Enviamos como POST pero con el truco del _method = PUT para que la API lo entienda
        $response = $http->post("http://127.0.0.1:8000/api/usuarios/{$id}", [
            '_method' => 'PUT', 
            'name' => $request->nombre, // Cambiamos 'nombre' a 'name' para que la API lo reciba
            'email' => $request->email,
            'telefono' => $request->telefono,
            'rol' => $request->rol,
            'activo' => $request->has('activo') ? 1 : 0,
            'password' => $request->filled('password') ? $request->password : null,
        ]);

        if ($response->successful()) {
            return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
        }

        $errorApi = $response->json('mensaje') ?? 'Error al actualizar el usuario.';
        return back()->with('error', $errorApi)->withInput();
    }

   public function destroy($id)
    {
        // 1. Le pegamos directo a la API con tu token
        $response = Http::withToken(session('api_token'))
            ->acceptJson() 
            ->delete("http://127.0.0.1:8000/api/usuarios/" . $id);

        // 2. Si la API borró con éxito (Status 200)
        if ($response->successful()) {
            return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
        }

        // 3. Si la API nos rechaza o falla
        $errorApi = $response->json('mensaje') ?? 'Error en la API al intentar borrar.';
        return redirect()->route('usuarios.index')->with('error', $errorApi);
    }

    // --- REPARACIÓN DE AGREGAR USUARIO ---
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email', 
            'password' => 'required|min:4',
            'rol' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $http = Http::withToken(session('api_token'))->acceptJson();

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $http = $http->attach(
                'foto', 
                file_get_contents($foto->getPathname()), 
                $foto->getClientOriginalName()
            );
        }

        // Petición POST a la API
        $response = $http->post('http://127.0.0.1:8000/api/usuarios', [
            'name' => $request->nombre,
            'email' => $request->email,
            'password' => $request->password, 
            'telefono' => $request->telefono,
            'rol' => $request->rol,
            'activo' => $request->has('activo') ? 1 : 0,
        ]);

        if ($response->successful()) {
            // Regresamos directo a la tabla de usuarios
            return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente');
        }

        $errorApi = $response->json('mensaje') ?? 'El correo ya existe o los datos son inválidos.';
        return back()->with('error', $errorApi)->withInput();
    }
}