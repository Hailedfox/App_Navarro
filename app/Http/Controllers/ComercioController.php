<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProxyService; 
use Illuminate\Support\Facades\Storage;
// Eliminamos el uso de Auth nativo porque tu proyecto usa sesiones manuales

class ComercioController extends Controller
{
    protected $proxy; 

    public function __construct(ProxyService $proxy) 
    {
        $this->proxy = $proxy;
    }

    public function index()
    {
        // Forzamos la obtención del usuario de la sesión para el Nav
        $usuario = session('usuario');

        $res = $this->proxy->get('comercios');
        
        if (isset($res['data'])) {
            $comercios = $res['data'];
        } elseif (is_array($res)) {
            $comercios = $res;
        } else {
            $comercios = [];
        }

        // Pasamos el usuario explícitamente a la vista para asegurar el Nav de Master
        return view('Proyecto.Comercios.index', compact('comercios', 'usuario'));
    }

    public function create()
    {
        return view('Proyecto.Comercios.Formulario1');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'id_usuario' => 'required', 
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $rutaFoto = null;
        if ($request->hasFile('foto')) {
            $rutaFoto = $request->file('foto')->store('fotos_comercios', 'public');
        }

        $this->proxy->post('comercios', [
            'id_usuario'       => $request->id_usuario,
            'nombre'           => $request->nombre,
            'descripcion'      => $request->descripcion,
            'direccion'        => $request->direccion,
            'ciudad'           => $request->ciudad,
            'horario_apertura' => $request->horario_apertura,
            'horario_cierre'   => $request->horario_cierre,
            'activo'           => $request->has('activo') ? 1 : 0,
            'foto'             => $rutaFoto,
        ]);

        return redirect()->route('comercios.index')->with('success', 'Comercio creado con éxito');
    }

    public function edit($id)
    {
        $res = $this->proxy->get("comercios/$id");
        $comercio = $res['data'] ?? $res;

        return view('Proyecto.Comercios.edit', compact('comercio'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'foto' => 'nullable|image|max:2048'
        ]);

        $res = $this->proxy->get("comercios/$id");
        $comercio = $res['data'] ?? $res;

        $data = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'direccion' => $request->direccion,
            'ciudad' => $request->ciudad,
            'horario_apertura' => $request->horario_apertura,
            'horario_cierre' => $request->horario_cierre,
            'activo' => $request->has('activo') ? 1 : 0
        ];

        if ($request->hasFile('foto')) {
            if (isset($comercio['foto'])) {
                Storage::disk('public')->delete($comercio['foto']);
            }
            $data['foto'] = $request->file('foto')->store('fotos_comercios', 'public');
        }

        $this->proxy->update('comercios', $id, $data);

        return redirect()->route('comercios.index')->with('success', 'Comercio actualizado');
    }

    public function destroy($id)
    {
        // MODIFICACIÓN AQUÍ: Validamos contra la sesión del Proxy, no contra Auth::user()
        $usuario = session('usuario');
        
        if (!$usuario || strtolower($usuario['rol'] ?? '') !== 'master') {
            return redirect()->route('comercios.index')->with('error', 'Solo los administradores Master pueden borrar comercios.');
        }

        $res = $this->proxy->get("comercios/$id");
        $comercio = $res['data'] ?? $res;
        
        if (isset($comercio['foto'])) {
            Storage::disk('public')->delete($comercio['foto']);
        }

        $this->proxy->delete('comercios', $id);

        return redirect()->route('comercios.index')->with('success', 'Comercio eliminado');
    }
}