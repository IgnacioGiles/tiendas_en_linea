@extends('layouts.admin')

@section('title', 'Ver Producto')

@section('header', 'Detalle del Producto')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Información Básica</h5>
                <table class="table table-bordered">
                    <table>
                        <th>ID</th>
                        <td>{{ $producto->cod_producto }}</div>
                    </tr>
                    <tr>
                        <th>Nombre</th>
                        <td>{{ $producto->nombre }}</div>
                    </tr>
                    <tr>
                        <th>Descripción</th>
                        <td>{{ $producto->descripcion ?? '-' }}</div>
                    </tr>
                    <tr>
                        <th>Precio</th>
                        <td>Bs {{ number_format($producto->precio, 2) }}</div>
                    </td>
                    <tr>
                        <th>Costo</th>
                        <td>Bs {{ number_format($producto->costo, 2) }}</div>
                    </tr>
                    <tr>
                        <th>Imagen</th>
                        <td>
                            @if($producto->imagen)
                                <img src="{{ asset('images/productos/' . $producto->imagen) }}" style="max-width: 150px; max-height: 150px; border-radius: 5px;">
                                <br>
                                <small class="text-muted">{{ $producto->imagen }}</small>
                            @else
                                <span class="badge bg-secondary">Sin imagen</span>
                            @endif
                        </div>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>
                            @if($producto->estado)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </div>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Clasificación</h5>
                <table class="table table-bordered">
                    <tr>
                        <th>Categoría</th>
                        <td>{{ $producto->categoria->nombre ?? '-' }}</div>
                    </tr>
                    <tr>
                        <th>Marca</th>
                        <td>{{ $producto->marca->nombre ?? '-' }}</div>
                    </tr>
                    <tr>
                        <th>Género</th>
                        <td>{{ $producto->genero->nombre ?? '-' }}</div>
                    </tr>
                    <tr>
                        <th>Industria</th>
                        <td>{{ $producto->industria->nombre ?? '-' }}</div>
                    </tr>
                </table>
            </div>
        </div>
        
        <h5 class="mt-4">Variantes</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>SKU</th>
                        <th>Talla</th>
                        <th>Color</th>
                        <th>Stock</th>
                        <th>Precio Extra</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($producto->variantes as $variante)
                        <tr>
                            <td>{{ $variante->sku }}</div>
                            <td>{{ $variante->talla->nombre ?? '-' }}</div>
                            <td>{{ $variante->color->nombre ?? '-' }}</div>
                            <td @if($variante->stock <= 5) class="text-danger fw-bold" @endif>
                                {{ $variante->stock }}
                            </div>
                            <td>Bs {{ number_format($variante->precio_extra, 2) }}</div>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay variantes registradas</div>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('admin.productos.edit', $producto->cod_producto) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>
@endsection