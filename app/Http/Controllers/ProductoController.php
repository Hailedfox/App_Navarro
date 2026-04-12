<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProxyService;

class ProductoController extends Controller
{
    protected $proxy;

    public function __construct(ProxyService $proxy)
    {
        $this->proxy = $proxy;
    }

    public function index()
    {
        $res = $this->proxy->get('productos');
        $productos = $res['data'] ?? (is_array($res) ? $res : []);
        
        if (!is_array($productos)) {
            $productos = [];
        }
        
        return view('Proyecto.Productos.index', compact('productos'));
    }

    public function create()
    {
        $res = $this->proxy->get('comercios');
        $comercios = $res['data'] ?? (is_array($res) ? $res : []);
        
        return view('Proyecto.Productos.Formulario3', compact('comercios'));
    }

    public function store(Request $request)
    {
                // Validación de datos
        $request->validate([
            'id_comercio' => 'required',
            'nombre' => 'required|string|max:150',
            'precio_original' => 'required|numeric',
            'precio_descuento' => 'required|numeric',
            'cantidad_disponible' => 'required|integer',
            'fecha_caducidad' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120' // 5MB
        ]);

        $data = $request->except(['_token', 'foto']);
        $data['activo'] = $request->has('activo') ? 1 : 0;

        $response = $this->proxy->post('productos', $data, $request->file('foto'));

        if (isset($response['status']) && $response['status'] == true) {
            return redirect()->route('productos.index')->with('success', 'Producto guardado correctamente');
        }

        $errorApi = $response['mensaje'] ?? 'Error de conexión con la API.';
        return back()->with('error', $errorApi)->withInput();
    }

    public function edit($id)
    {
            // Obtener producto y comercios para el formulario
        $resProducto = $this->proxy->get("productos/{$id}");
        $resComercios = $this->proxy->get('comercios');

        $productoData = $resProducto['data'] ?? $resProducto;
        $comercios = $resComercios['data'] ?? (is_array($resComercios) ? $resComercios : []);

        $producto = (object) $productoData;

        return view('Proyecto.Productos.edit', compact('producto', 'comercios'));
    }

    public function update(Request $request, $id)
    {
        // Validación de datos
        $data = $request->except(['_token', '_method', 'foto']);
        $data['activo'] = $request->has('activo') ? 1 : 0;

        // ¡REPARADO! Mandamos todo al ProxyService para que la API maneje la foto
        $response = $this->proxy->update('productos', $id, $data, $request->file('foto'));

        if (is_null($response)) {
            return back()->with('error', 'Error de conexión con la API.')->withInput();
        }

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
    }

    public function destroy($id)
    {
        // Verificar permisos de usuario
        if (!session()->has('usuario') || session('usuario')['rol'] !== 'master') {
            return redirect()->route('productos.index')->with('error', 'No tienes permisos.');
        }

        $this->proxy->delete('productos', $id);
        return redirect()->route('productos.index')->with('success', 'Producto eliminado');
    }
}