<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarritoController extends Controller
{
    // Mostrar el carrito
    public function index()
    {
        $carrito = session()->get('carrito', []);
        return view('Proyecto.Carrito.index', compact('carrito'));
    }

    // Agregar producto al carrito
    public function agregar(Request $request)
    {
        $id = $request->id;
        $carrito = session()->get('carrito', []);

        // Si el producto ya está, solo sumamos la cantidad
        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] += $request->cantidad;
        } else {
            // Si no está, lo creamos en la sesión
            $carrito[$id] = [
                'nombre' => $request->nombre,
                'precio' => $request->precio,
                'cantidad' => $request->cantidad,
                'foto' => $request->foto
            ];
        }

        session()->put('carrito', $carrito);
        return back()->with('success', '¡Producto agregado al carrito!');
    }

    // Actualizar cantidad desde la vista del carrito
    public function actualizar(Request $request)
    {
        $carrito = session()->get('carrito');
        
        if (isset($carrito[$request->id])) {
            $carrito[$request->id]['cantidad'] = $request->cantidad;
            session()->put('carrito', $carrito);
        }

        return back()->with('success', 'Cantidad actualizada');
    }

    // Eliminar un solo producto
    public function eliminar($id)
    {
        $carrito = session()->get('carrito');

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }

        return back()->with('success', 'Producto eliminado del carrito');
    }

    // Vaciar todo el carrito
    public function vaciar()
    {
        session()->forget('carrito');
        return back()->with('success', 'El carrito ha sido vaciado');
    }
}