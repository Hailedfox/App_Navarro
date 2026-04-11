@extends('Proyecto.Nav2.Nav')

@section('titulo-pagina', '- Inventario')

@section('contenido')

<style>
    .fondo-ondas-animado {
        background: linear-gradient(-45deg, #152a5b, #2e89a5, #13599b, #fc6a95);
        background-size: 400% 400%;
        animation: gradientMovement 10s ease infinite;
    }
    @keyframes gradientMovement {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
</style>

<div class="fixed inset-0 -z-10 fondo-ondas-animado"></div>

<div class="container mx-auto px-4 sm:px-8 pt-24 min-h-screen">
    <div class="py-8">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-white drop-shadow-md">Inventario de Productos</h2>
            <a href="{{ route('productos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow-lg transition duration-150">
                <i class="fas fa-plus mr-2"></i> Nuevo Producto
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="-mx-4 sm:-mx-8 px-4 sm:px-8 py-4 overflow-x-auto">
            <div class="inline-block min-w-full shadow-xl rounded-xl overflow-hidden bg-white">
                <table class="min-w-full leading-normal">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase">Foto / Producto / ID</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase">Precios</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase">Stock</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase">Caducidad</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold uppercase">Estado</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productos as $producto)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-12 w-12">
                                            @if (isset($producto['foto']) && $producto['foto'])
                                                <img class="h-12 w-12 rounded object-cover border" src="http://127.0.0.1:8000/storage/{{ $producto['foto'] }}" alt="Foto">
                                            @else
                                                <img class="h-12 w-12 rounded object-cover border" src="https://via.placeholder.com/100" alt="Sin imagen">
                                            @endif
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-gray-900 whitespace-no-wrap font-bold text-base">{{ $producto['nombre'] }}</p>
                                            <p class="text-gray-500 text-xs mt-1">ID: {{ $producto['id_producto'] ?? 'N/A' }} | Cat: {{ $producto['id_categoria'] ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                    <p class="text-gray-400 line-through text-xs">${{ number_format($producto['precio_original'] ?? 0, 2) }}</p>
                                    <p class="text-green-600 font-bold text-lg">${{ number_format($producto['precio_descuento'] ?? 0, 2) }}</p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                    <p class="text-gray-900 font-medium">{{ $producto['cantidad_disponible'] ?? 0 }} un.</p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                    <p class="text-gray-900">{{ isset($producto['fecha_caducidad']) ? \Carbon\Carbon::parse($producto['fecha_caducidad'])->format('d/m/Y') : 'N/A' }}</p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                    @if (isset($producto['activo']) && $producto['activo'])
                                        <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                            <span class="absolute inset-0 bg-green-200 opacity-50 rounded-full border border-green-300"></span>
                                            <span class="relative text-xs">Activo</span>
                                        </span>
                                    @else
                                        <span class="relative inline-block px-3 py-1 font-semibold text-red-900 leading-tight">
                                            <span class="absolute inset-0 bg-red-200 opacity-50 rounded-full border border-red-300"></span>
                                            <span class="relative text-xs">Inactivo</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 text-sm text-center">
                                    <div class="flex item-center justify-center space-x-4">
                                        <a href="{{ route('productos.edit', $producto['id_producto'] ?? $producto['id']) }}" class="text-blue-500 hover:text-blue-700 transform hover:scale-110 text-lg">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if (session()->has('usuario') && session('usuario')['rol'] == 'master')
                                            <form action="{{ route('productos.destroy', $producto['id_producto'] ?? $producto['id']) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas borrar?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 transform hover:scale-110 text-lg bg-transparent border-none cursor-pointer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 bg-white text-center text-gray-500">No hay productos registrados aún.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection