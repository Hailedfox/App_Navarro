@extends('/Proyecto/Nav2/nav')

@section('titulo-pagina2', '- Panel Principal')

@section('contenido')  

<style>
    /* 1. PALETA DE COLORES: Degradado "Mercado Fresco" (Verdes y Naranjas) */
    .fondo-ondas-animado {
        background: linear-gradient(-45deg, #1a4731, #2d6a4f, #f97316, #fb923c);
        background-size: 400% 400%;
        animation: gradientMovement 12s ease infinite;
    }

    @keyframes gradientMovement {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* 2. EFECTO DE ELEVACIÓN (Hover) en las tarjetas */
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.3);
        border-color: #f97316; /* Borde naranja al hacer hover */
    }

    /* 3. Estilo para el contenedor de imagen (uniformidad) */
    .image-container {
        height: 12rem; /* Altura fija para todas las fotos */
        width: 100%;
        overflow: hidden;
        border-radius: 0.75rem; /* rounded-xl */
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f3f4f6; /* bg-gray-100 */
    }
    .product-image {
        height: 100%;
        width: 100%;
        object-fit: cover; /* Recorta la imagen para llenar el contenedor sin deformarse */
    }
</style>

<section class="bg-gray-50 py-8 antialiased dark:bg-gray-900 fondo-ondas-animado pt-24" >
  <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
    
    <div class="mb-6 items-end justify-between space-y-4 sm:flex sm:space-y-0 md:mb-10">
      <div>
        <nav class="flex" aria-label="Breadcrumb">
          <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
              <a href="#" class="inline-flex items-center text-sm font-medium text-white hover:text-orange-200 transition-colors">
                <svg class="me-2.5 h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                  <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                </svg>
                Inicio
              </a>
            </li>
            <li aria-current="page">
              <div class="flex items-center">
                <svg class="h-5 w-5 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" />
                </svg>
                <span class="ms-1 text-sm font-medium text-white md:ms-2">Catálogo General</span>
              </div>
            </li>
          </ol>
        </nav>
        <h2 class="mt-3 text-3xl font-extrabold text-white sm:text-4xl drop-shadow-md">Nuestros Productos</h2>
        <p class="text-green-100 mt-1">Frescura y calidad garantizada en cada enlatado y perecedero.</p>
      </div>
      
      <div class="flex items-center space-x-3">
        <button type="button" class="flex items-center justify-center rounded-lg border border-gray-100 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition-colors sm:w-auto">
          <svg class="-ms-0.5 me-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z" />
          </svg>
          Filtrar
        </button>
        <button type="button" class="flex items-center justify-center rounded-lg border border-gray-100 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition-colors sm:w-auto">
          <svg class="-ms-0.5 me-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M7 4l3 3M7 4 4 7m9-3h6l-6 6h6m-6.5 10 3.5-7 3.5 7M14 18h4" />
          </svg>
          Ordenar
        </button>
      </div>
    </div>

    {{-- ALERTA DE ÉXITO AL AGREGAR AL CARRITO --}}
    @if(session('success'))
        <div id="alerta-carrito" class="bg-green-500 text-white font-bold p-4 rounded-xl shadow-lg mb-6 flex justify-between items-center transform transition-all duration-500">
            <span><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</span>
            <button onclick="document.getElementById('alerta-carrito').style.display='none'" class="text-white hover:text-green-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <div class="mb-4 grid gap-6 sm:grid-cols-2 md:mb-8 lg:grid-cols-3 xl:grid-cols-4">
      
      @forelse($productos as $producto)
      <div class="product-card rounded-2xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 flex flex-col justify-between">
        
        <div>
            <div class="image-container">
              <a href="#">
                @if(isset($producto['foto']) && $producto['foto'])
                    <img class="product-image" src="http://127.0.0.1:8000/storage/{{ $producto['foto'] }}" alt="{{ $producto['nombre'] }}" />
                @else
                    <div class="flex flex-col items-center justify-center text-gray-400">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs mt-1">Sin Imagen</span>
                    </div>
                @endif
              </a>
            </div>
            
            <div class="pt-5">
              <div class="mb-3 flex items-center justify-between gap-4">
                <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-bold text-orange-700"> 
                    Disponible: {{ $producto['cantidad_disponible'] ?? 0 }} 
                </span>
              </div>

              <a href="#" class="text-xl font-bold leading-tight text-gray-950 hover:text-green-700 hover:underline dark:text-white truncate block" title="{{ $producto['nombre'] }}">
                {{ $producto['nombre'] }}
              </a>

              <ul class="mt-3 flex items-center gap-4 border-t border-gray-100 pt-3 dark:border-gray-700">
                <li class="flex items-center gap-1.5">
                  <svg class="h-4 w-4 text-green-600 dark:text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h6l2 4m-8-4v8m0-8V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v9h2m8 0H9m4 0h2m4 0h2v-4m0 0h-5m3.5 5.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Zm-10 0a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z" /></svg>
                  <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Entrega Rápida</p>
                </li>
                <li class="flex items-center gap-1.5">
                  <svg class="h-4 w-4 text-green-600 dark:text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M8 7V6c0-.6.4-1 1-1h11c.6 0 1 .4 1 1v7c0 .6-.4 1-1 1h-1M3 18v-7c0-.6.4-1 1-1h11c.6 0 1 .4 1 1v7c0 .6-.4 1-1 1H4a1 1 0 0 1-1-1Zm8-3.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" /></svg>
                  <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Mejor Precio</p>
                </li>
              </ul>
            </div>
        </div>

        <div class="mt-5 flex items-center justify-between gap-4 border-t border-gray-100 pt-4 dark:border-gray-700">
          <p class="text-3xl font-extrabold leading-tight text-gray-950 dark:text-white">
            ${{ number_format($producto['precio_descuento'] ?? $producto['precio_original'], 2) }}
          </p>

          {{-- NUEVO FORMULARIO PARA AGREGAR AL CARRITO --}}
          <form action="{{ route('carrito.agregar') }}" method="POST" class="m-0">
              @csrf
              <input type="hidden" name="id" value="{{ $producto['id_producto'] ?? $producto['id'] }}">
              <input type="hidden" name="nombre" value="{{ $producto['nombre'] }}">
              <input type="hidden" name="precio" value="{{ $producto['precio_descuento'] ?? $producto['precio_original'] }}">
              <input type="hidden" name="foto" value="{{ $producto['foto'] ?? '' }}">
              <input type="hidden" name="cantidad" value="1">
              
              <button type="submit" class="inline-flex items-center rounded-xl bg-green-700 px-6 py-3 text-sm font-bold text-white hover:bg-orange-600 transition-colors shadow-sm cursor-pointer">
                <svg class="-ms-2 me-2 h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6" />
                </svg>
                Agregar
              </button>
          </form>
        </div>

      </div>
      
      @empty
      <div class="col-span-full py-16 text-center bg-white/10 rounded-2xl border-2 border-dashed border-white/20">
          <svg class="w-16 h-16 mx-auto text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
          <p class="text-white text-xl font-semibold mt-4">Nuestro almacén está temporalmente vacío.</p>
          <p class="text-green-100 mt-1">Estamos reabasteciendo la frescura. Vuelve pronto.</p>
      </div>
      @endforelse

    </div>
  </div>
</section>

@endsection