@extends('/Proyecto/Nav2/nav')

@section('titulo-pagina2', '- Mi Carrito')

@section('contenido')
<div class="container mx-auto pt-24 px-4 min-h-screen">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-8"><i class="fas fa-shopping-cart text-orange-500"></i> Mi Carrito de Compras</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if(session('carrito') && count(session('carrito')) > 0)
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <table class="min-w-full leading-normal text-sm">
                <thead class="bg-gray-800 text-white uppercase">
                    <tr>
                        <th class="p-4 text-left">Producto</th>
                        <th class="p-4 text-center">Precio</th>
                        <th class="p-4 text-center">Cantidad</th>
                        <th class="p-4 text-center">Subtotal</th>
                        <th class="p-4 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php $totalGlobal = 0; @endphp
                    
                    @foreach(session('carrito') as $id => $item)
                        @php 
                            $subtotal = $item['precio'] * $item['cantidad']; 
                            $totalGlobal += $subtotal;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 flex items-center gap-4">
                                @if($item['foto'])
                                    <img src="http://127.0.0.1:8000/storage/{{ $item['foto'] }}" class="w-16 h-16 object-cover rounded shadow">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-gray-500"><i class="fas fa-image"></i></div>
                                @endif
                                <span class="font-bold text-gray-800">{{ $item['nombre'] }}</span>
                            </td>
                            <td class="p-4 text-center font-semibold text-gray-600">${{ number_format($item['precio'], 2) }}</td>
                            <td class="p-4 text-center">
                                <form action="{{ route('carrito.actualizar') }}" method="POST" class="flex items-center justify-center gap-2">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="w-16 border border-gray-300 rounded p-1 text-center">
                                    <button type="submit" class="text-blue-500 hover:text-blue-700" title="Actualizar">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="p-4 text-center font-black text-green-600">${{ number_format($subtotal, 2) }}</td>
                            <td class="p-4 text-center">
                                <a href="{{ route('carrito.eliminar', $id) }}" class="text-red-500 hover:text-red-700 text-lg" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="bg-gray-50 p-6 flex justify-between items-center border-t border-gray-200">
                <a href="{{ route('carrito.vaciar') }}" class="text-red-600 border border-red-600 px-4 py-2 rounded-lg hover:bg-red-600 hover:text-white transition font-bold">
                    <i class="fas fa-times-circle mr-1"></i> Vaciar Carrito
                </a>
                <div class="text-2xl font-black text-gray-900">
                    Total: <span class="text-green-600">${{ number_format($totalGlobal, 2) }}</span>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white p-10 text-center rounded-2xl shadow-xl">
            <i class="fas fa-shopping-basket text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-600">Tu carrito está vacío</h3>
            <a href="{{ route('inicio') }}" class="mt-6 inline-block bg-blue-600 text-white font-bold py-3 px-8 rounded-full hover:bg-blue-700 transition">Ir al Catálogo</a>
        </div>
    @endif
</div>
@endsection