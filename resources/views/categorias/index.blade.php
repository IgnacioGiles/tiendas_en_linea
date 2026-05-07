@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8">📑 Categorías</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categorias as $categoria)
            <a href="{{ route('productos.categoria', $categoria->codCategoria) }}" 
               class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition-smooth group">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-4xl mb-3">
                            @switch($categoria->nombre)
                                @case('Electrónicos') 📱 @break
                                @case('Ropa') 👕 @break
                                @case('Hogar') 🏠 @break
                                @case('Deportes') ⚽ @break
                                @case('Libros') 📚 @break
                                @default 📦
                            @endswitch
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-smooth">
                            {{ $categoria->nombre }}
                        </h3>
                        <p class="text-gray-500 mt-1">{{ $categoria->productos_count }} productos</p>
                    </div>
                    <div class="text-blue-500 group-hover:translate-x-2 transition-smooth">
                        →
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection