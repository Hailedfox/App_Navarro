<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProxyService; 

class ComercioController extends Controller
{
    protected $proxy; 

    public function __construct(ProxyService $proxy) 
    {
        $this->proxy = $proxy;
    }

    public function index()
    {
        $usuario = session('usuario');

        $res = $this->proxy->get('comercios');
        
        if (isset($res['data'])) {
            $comercios = $res['data'];
        } elseif (is_array($res)) {
            $comercios = $res;
        } else {
            $comercios = [];
        }

        return view('Proyecto.Comercios.index', compact('comercios', 'usuario'));
    }

    public function create()
    {
        return view('Proyecto.Comercios.Formulario1');
    }

    public function store(Request $request)
    {
        // 1. Quitamos la exigencia del id_usuario aquí
        $request->validate([
            'nombre' => 'required|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Subimos a 5MB por si acaso
        ]);

        // 2. Sacamos el ID del dueño directamente de la sesión de quien está logueado
        // Si por algo falla, le ponemos un 1 de emergencia
        $id_dueño = session('usuario.id') ?? session('usuario.id_usuario') ?? 1;

        $datos = [
            'id_usuario'       => $id_dueño,
            'nombre'           => $request->nombre,
            'descripcion'      => $request->descripcion,
            'direccion'        => $request->direccion,
            'ciudad'           => $request->ciudad,
            'horario_apertura' => $request->horario_apertura,
            'horario_cierre'   => $request->horario_cierre,
            'activo'           => $request->has('activo') ? 1 : 0,
        ];

        // 3. Mandamos la foto usando el ProxyService (igual que en Productos)
        $response = $this->proxy->post('comercios', $datos, $request->file('foto'));

        // 4. Validaciones anticaídas
        if (is_null($response)) {
            return back()->with('error', 'Error de conexión. ¿Está encendido el puerto 8000?')->withInput();
        }

        if (isset($response['status']) && $response['status'] == true) {
            return redirect()->route('comercios.index')->with('success', 'Comercio creado con éxito');
        }

        $errorApi = $response['mensaje'] ?? ($response['message'] ?? 'Error desconocido en la API.');
        return back()->with('error', $errorApi)->withInput();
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
            'foto' => 'nullable|image|max:5120'
        ]);

        $datos = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'direccion' => $request->direccion,
            'ciudad' => $request->ciudad,
            'horario_apertura' => $request->horario_apertura,
            'horario_cierre' => $request->horario_cierre,
            'activo' => $request->has('activo') ? 1 : 0
        ];

        // Usamos el Proxy para actualizar con foto
        $response = $this->proxy->update('comercios', $id, $datos, $request->file('foto'));

        if (is_null($response)) {
            return back()->with('error', 'Error de conexión con la API.')->withInput();
        }

        return redirect()->route('comercios.index')->with('success', 'Comercio actualizado');
    }

    public function destroy($id)
    {
        $usuario = session('usuario');
        
        if (!$usuario || strtolower($usuario['rol'] ?? '') !== 'master') {
            return redirect()->route('comercios.index')->with('error', 'Solo los administradores Master pueden borrar comercios.');
        }

        $this->proxy->delete('comercios', $id);

        return redirect()->route('comercios.index')->with('success', 'Comercio eliminado');
    }
}