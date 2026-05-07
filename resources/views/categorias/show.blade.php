@extends('layouts.app')

@section('title', $categoria->nombre)

@section('content')
<div class="container mx-auto">
    <div class="mb-6">
        <a href="{{ route('categorias.index') }}" class="text-blue-500 hover:text-blue-700">
            ← Volver a categorías
        </a>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center space-x-4">
            <div class="text-5xl">
                @switch($categoria->nombre)
                    @case('Electrónicos') 📱 @break
                    @case('Ropa') 👕 @break
                    @case('Hogar') 🏠 @break
                    @case('Deportes') ⚽ @break
                    @case('Libros') 📚 @break
                    @default 📦
                @endswitch
            </div>
            <div>
                <h1 class="text-3xl font-bold">{{ $categoria->nombre }}</h1>
                <p class="text-gray-600">{{ $categoria->descripcion ?? 'Productos en esta categoría' }}</p>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($productos as $producto)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-smooth">
                <div class="p-5">
                    <div class="mb-2">
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                            {{ $producto->marca->nombre ?? 'Sin marca' }}
                        </span>
                    </div>
                    <h3 class="font-bold text-lg mb-2 line-clamp-2">{{ $producto->nombre }}</h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $producto->descripcion }}</p>
                    <p class="text-2xl font-bold text-blue-600 mb-4">${{ number_format($producto->precio, 2) }}</p>
                    
                    <form action="{{ route('carrito.agregar') }}" method="POST" class="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="producto_id" value="{{ $producto->codProducto }}">
                        <input type="hidden" name="cantidad" value="1">
                        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition-smooth">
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
    
    <div class="mt-8">
        {{ $productos->links() }}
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