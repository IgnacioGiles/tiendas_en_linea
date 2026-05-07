@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl text-white p-12 mb-12 text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Bienvenido a TiendaOnline</h1>
    <p class="text-xl mb-8">Los mejores productos al mejor precio</p>
    <a href="{{ route('productos.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
        Ver Productos
    </a>
</div>

<!-- Categorías Destacadas -->
<div class="mb-12">
    <h2 class="text-2xl font-bold mb-6">Categorías Destacadas</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($categorias as $categoria)
            <a href="{{ route('productos.categoria', $categoria->codCategoria) }}" 
               class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition group">
                <div class="text-4xl mb-2">
                    @switch($categoria->nombre)
                        @case('Electrónicos')
                            📱
                            @break
                        @case('Ropa')
                            👕
                            @break
                        @case('Hogar')
                            🏠
                            @break
                        @case('Deportes')
                            ⚽
                            @break
                        @case('Libros')
                            📚
                            @break
                        @default
                            📦
                    @endswitch
                </div>
                <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition">{{ $categoria->nombre }}</h3>
                <p class="text-sm text-gray-500">{{ $categoria->productos_count }} productos</p>
            </a>
        @endforeach
    </div>
</div>

<!-- Productos Destacados -->
<div>
    <h2 class="text-2xl font-bold mb-6">Productos Destacados</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($productosDestacados as $producto)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition product-card">
                <div class="p-5">
                    <div class="mb-2">
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                            {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                        </span>
                    </div>
                    <h3 class="font-bold text-lg mb-2 line-clamp-2">{{ $producto->nombre }}</h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $producto->descripcion }}</p>
                    <p class="text-2xl font-bold text-blue-600 mb-4">${{ number_format($producto->precio, 2) }}</p>
                    
                    <form action="{{ route('carrito.agregar') }}" method="POST" class="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="producto_id" value="{{ $producto->codProducto }}">
                        <input type="hidden" name="cantidad" value="1">
                        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
                            🛒 Agregar al Carrito
                        </button>
                    </form>
                    
                    <a href="{{ route('productos.show', $producto->codProducto) }}" 
                       class="block text-center mt-2 text-blue-500 hover:text-blue-700 text-sm">
                        Ver detalles →
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var data = form.serialize();
        
        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    updateCartCount();
                    showNotification(response.message, 'success');
                }
            },
            error: function(xhr) {
                var message = 'Error al agregar al carrito';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showNotification(message, 'error');
            }
        });
    });
});
</script>
@endpush