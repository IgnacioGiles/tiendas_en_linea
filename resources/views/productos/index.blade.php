@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Productos</h2>
    <div>
        Mostrando {{ $productos->firstItem() ?? 0 }} - {{ $productos->lastItem() ?? 0 }} de {{ $productos->total() }} productos
    </div>
</div>

{{-- Mostrar filtros activos con nombres --}}
@php
    $filtrosTexto = [];
    if(request('categoria')) {
        $cat = $categorias->firstWhere('cod_categoria', request('categoria'));
        if($cat) $filtrosTexto[] = 'Categoría: ' . $cat->nombre;
    }
    if(request('marcas')) {
        $nombresMarcas = [];
        foreach(request('marcas') as $marcaId) {
            $m = $marcas->firstWhere('cod_marca', $marcaId);
            if($m) $nombresMarcas[] = $m->nombre;
        }
        if(!empty($nombresMarcas)) $filtrosTexto[] = 'Marcas: ' . implode(', ', $nombresMarcas);
    }
    if(request('genero')) {
        $gen = $generos->firstWhere('cod_genero', request('genero'));
        if($gen) $filtrosTexto[] = 'Género: ' . $gen->nombre;
    }
    if(request('precio_min')) $filtrosTexto[] = 'Precio mínimo: Bs ' . request('precio_min');
    if(request('precio_max')) $filtrosTexto[] = 'Precio máximo: Bs ' . request('precio_max');
@endphp

@if(count($filtrosTexto) > 0)
    <div class="alert alert-info small mb-3">
        <strong>Filtros aplicados:</strong> {{ implode(' | ', $filtrosTexto) }}
    </div>
@endif

@if($productos->isEmpty())
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> No hay productos disponibles con los filtros seleccionados.
        <br>
        <a href="{{ route('productos.index') }}" class="btn btn-primary mt-3">Limpiar filtros</a>
    </div>
@else
    <div class="row">
        @foreach($productos as $producto)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="text-center p-3 bg-light" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                        @if($producto->imagen && file_exists(public_path('images/productos/' . $producto->imagen)))
                            <img src="{{ asset('images/productos/' . $producto->imagen) }}" 
                                 class="img-fluid" style="max-height: 150px; object-fit: contain;">
                        @else
                            <i class="bi bi-image fs-1 text-muted"></i>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $producto->nombre }}</h5>
                        @if($producto->marca)
                            <span class="badge bg-secondary">{{ $producto->marca->nombre }}</span>
                        @endif
                        @if($producto->genero)
                            <span class="badge bg-info">{{ $producto->genero->nombre }}</span>
                        @endif
                        <h4 class="text-primary mt-2">Bs {{ number_format($producto->precio, 2) }}</h4>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('productos.show', $producto->cod_producto) }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-eye"></i> Ver Detalles
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $productos->withQueryString()->links() }}
    </div>
@endif
@endsection