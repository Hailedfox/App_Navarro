<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProxyService; // Importante para conectar con la API
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    protected $proxy;

    public function __construct(ProxyService $proxy)
    {
        $this->proxy = $proxy;
    }

   public function index()
    {
        // 1. Pedimos los productos al Proxy
        $res = $this->proxy->get('productos');
        
        // 2. Extraemos la lista real de productos. 
        // Si la API manda los datos en 'data', los tomamos. Si no, usamos el array tal cual.
        // Si todo falla, mandamos un array vacío [].
        $productos = $res['data'] ?? (is_array($res) ? $res : []);
        
        // 3. Verificación extra: Si por algún motivo 'productos' no es una lista, lo reseteamos
        if (!is_array($productos)) {
            $productos = [];
        }
        
        return view('Proyecto.Productos.index', compact('productos'));
    }

   public function create()
    {
        $res = $this->proxy->get('comercios');
        // Si la API falla, mandamos array vacío para que el @foreach no truene
        $comercios = $res['data'] ?? (is_array($res) ? $res : []);
        
        return view('Proyecto.Productos.Formulario3', compact('comercios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_comercio' => 'required',
            'nombre' => 'required|string|max:150',
            'precio_original' => 'required|numeric',
            'precio_descuento' => 'required|numeric',
            'cantidad_disponible' => 'required|integer',
            'fecha_caducidad' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Usamos Http directo para enviar la foto correctamente a la API
        $http = \Illuminate\Support\Facades\Http::withToken(session('api_token'))->acceptJson();

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $http = $http->attach(
                'foto', 
                file_get_contents($foto->getPathname()), 
                $foto->getClientOriginalName()
            );
        }

        $response = $http->post('http://127.0.0.1:8000/api/productos', [
            'id_comercio' => $request->id_comercio,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio_original' => $request->precio_original,
            'precio_descuento' => $request->precio_descuento,
            'cantidad_disponible' => $request->cantidad_disponible,
            'fecha_caducidad' => $request->fecha_caducidad,
            'activo' => $request->has('activo') ? 1 : 0,
        ]);

        if ($response->successful()) {
            return redirect()->route('productos.index')->with('success', 'Producto guardado correctamente');
        }

        return back()->with('error', 'Error al guardar en la API: ' . $response->json('mensaje'))->withInput();
    }

    public function edit($id)
    {
        $resProducto = $this->proxy->get("productos/{$id}");
        $resComercios = $this->proxy->get('comercios');

        // Extraemos los datos de la caja 'data' si existe, si no, el array directo
        $productoData = $resProducto['data'] ?? $resProducto;
        $comercios = $resComercios['data'] ?? (is_array($resComercios) ? $resComercios : []);

        // CONVERTIMOS A OBJETO para que funcione la flechita -> en la vista
        $producto = (object) $productoData;

        return view('Proyecto.Productos.edit', compact('producto', 'comercios'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $data['activo'] = $request->has('activo') ? 1 : 0;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('productos', 'public');
        }

        $this->proxy->update('productos', $id, $data);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
    }
public function destroy($id)
    {
        // Revisamos tu control de permisos Master usando la sesión de la API
        if (!session()->has('usuario') || session('usuario')['rol'] !== 'master') {
            return redirect()->route('productos.index')->with('error', 'No tienes permisos.');
        }

        $this->proxy->delete('productos', $id);
        return redirect()->route('productos.index')->with('success', 'Producto eliminado');
    }
}