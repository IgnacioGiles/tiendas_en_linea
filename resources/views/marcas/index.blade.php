@extends('layouts.app')

@section('title', 'Marcas')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8">🏷️ Marcas</h1>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($marcas as $marca)
            <a href="{{ route('marcas.show', $marca->codMarca) }}" 
               class="bg-white rounded-lg shadow-md p-4 text-center hover:shadow-xl transition-smooth group">
                <div class="text-3xl mb-2">
                    @switch($marca->nombre)
                        @case('Samsung') 📱 @break
                        @case('Nike') 👟 @break
                        @case('Sony') 🎮 @break
                        @case('Adidas') 👕 @break
                        @case('LG') 📺 @break
                        @default 🏷️
                    @endswitch
                </div>
                <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-smooth">
                    {{ $marca->nombre }}
                </h3>
                <p class="text-xs text-gray-500 mt-1">{{ $marca->productos_count }} productos</p>
            </a>
        @endforeach
    </div>
</div>
@endsection