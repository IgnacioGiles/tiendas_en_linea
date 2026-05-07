@extends('layouts.app')

@section('title', 'Resultados de búsqueda: ' . $query)

@section('content')
<div class="container mx-auto">
    <div class="mb-6">
        <h1 class="text-3xl font-bold mb-2">Resultados de búsqueda</h1>
        <p class="text-gray-600">Mostrando resultados para: <span class="font-semibold">"{{ $query }}"</span></p>
        <p class="text-gray-500">{{ $productos->total() }} productos encontrados</p>
    </div>
    
    @if($productos->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($productos as $producto)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-smooth">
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
            {{ $productos->appends(['q' => $query])->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-6xl mb-4">🔍</div>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">No se encontraron productos</h2>
            <p class="text-gray-500 mb-6">No hay productos que coincidan con "{{ $query }}"</p>
            <a href="{{ route('productos.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition-smooth">
                Ver todos los productos
            </a>
        </div>
    @endif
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