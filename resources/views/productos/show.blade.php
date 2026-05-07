@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-body text-center py-5 bg-light">
                @if($producto->imagen)
                    <img src="{{ asset('images/productos/' . $producto->imagen) }}" class="img-fluid" style="max-height: 300px;">
                @else
                    <i class="bi bi-image fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Imagen del producto</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <h2>{{ $producto->nombre }}</h2>
                
                @if($producto->marca)
                    <span class="badge bg-info">Marca: {{ $producto->marca->nombre }}</span>
                @endif
                @if($producto->genero)
                    <span class="badge bg-secondary">{{ $producto->genero->nombre }}</span>
                @endif
                
                <hr>
                
                <h3 class="text-primary">Bs {{ number_format($producto->precio, 2) }}</h3>
                
                <p class="mt-3">{{ $producto->descripcion ?? 'Sin descripción' }}</p>
                
                <hr>
                
                @php
                    $primeraVariante = $producto->variantes->first();
                @endphp
                
                @if($primeraVariante)
                    <form action="{{ route('carrito.agregar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="variante_id" value="{{ $primeraVariante->id }}">
                        
                        <div class="mb-3">
                            <label class="form-label">Stock disponible: {{ $primeraVariante->stock }}</label>
                            <input type="number" name="cantidad" class="form-control" value="1" min="1" max="{{ $primeraVariante->stock }}" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-cart-plus"></i> Agregar al Carrito
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning">Producto no disponible temporalmente</div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(isset($relacionados) && $relacionados->count() > 0)
    <div class="mt-5">
        <h4>Productos Relacionados</h4>
        <div class="row">
            @foreach($relacionados as $rel)
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6>{{ $rel->nombre }}</h6>
                            <p class="text-primary">Bs {{ number_format($rel->precio, 2) }}</p>
                            <a href="{{ route('productos.show', $rel->cod_producto) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection