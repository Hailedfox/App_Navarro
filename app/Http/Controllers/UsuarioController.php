<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProxyService;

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
        $res = $this->proxy->get("usuarios/{$id}");
        $usuario = $res['data'] ?? null;

        return view('Proyecto.Usuarios.Formulario2', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $datos = [
            'name' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'rol' => $request->rol,
            'activo' => $request->has('activo') ? 1 : 0,
        ];

        if ($request->filled('password')) {
            $datos['password'] = $request->password;
        }

        $response = $this->proxy->update("usuarios", $id, $datos, $request->file('foto'));

        if (isset($response['status']) && $response['status'] == true) {
            return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
        }

        $errorApi = $response['mensaje'] ?? 'Error al actualizar el usuario.';
        return back()->with('error', $errorApi)->withInput();
    }

    public function destroy($id)
    {
        $response = $this->proxy->delete("usuarios", $id);

        if (isset($response['status']) && $response['status'] == true) {
            return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
        }

        $errorApi = $response['mensaje'] ?? 'Error en la API al intentar borrar.';
        return redirect()->route('usuarios.index')->with('error', $errorApi);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email', 
            'password' => 'required|min:4',
            'rol' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $datos = [
            'name' => $request->nombre,
            'email' => $request->email,
            'password' => $request->password, 
            'telefono' => $request->telefono,
            'rol' => $request->rol,
            'activo' => $request->has('activo') ? 1 : 0,
        ];

        $response = $this->proxy->post('usuarios', $datos, $request->file('foto'));

        if (isset($response['status']) && $response['status'] == true) {
            return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente');
        }

        $errorApi = $response['mensaje'] ?? 'El correo ya existe o los datos son inválidos.';
        return back()->with('error', $errorApi)->withInput();
    }
}