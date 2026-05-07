@extends('layouts.admin')

@section('title', 'Stock en Sucursal')

@section('header', 'Stock en Sucursal: ' . $sucursal->nombre)

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Información de la sucursal -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-building"></i> Información de la Sucursal</h5>
            </div>
            <div class="card-body">
                <p><strong>Dirección:</strong> {{ $sucursal->direccion }}</p>
                <p><strong>Fecha de registro:</strong> {{ $sucursal->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        <!-- Agregar stock -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Agregar/Actualizar Stock</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.sucursales.agregar.stock', $sucursal->cod_sucursal) }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Producto / Variante</label>
                            <select name="cod_producto_variante" class="form-select" required>
                                <option value="">Seleccionar producto...</option>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}">
                                        {{ $producto->producto->nombre }} 
                                        @if($producto->talla) - Talla: {{ $producto->talla->nombre }} @endif
                                        @if($producto->color) - Color: {{ $producto->color->nombre }} @endif
                                        (SKU: {{ $producto->sku }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Cantidad en Stock</label>
                            <input type="number" name="stock" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary form-control">
                                <i class="bi bi-save"></i> Guardar Stock
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tabla de stock actual -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-boxes"></i> Stock Actual</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Talla</th>
                                <th>Color</th>
                                <th>SKU</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sucursal->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->variante->producto->nombre ?? '-' }}</div>
                                <td>{{ $detalle->variante->talla->nombre ?? '-' }}</div>
                                <td>{{ $detalle->variante->color->nombre ?? '-' }}</div>
                                <td><code>{{ $detalle->variante->sku ?? '-' }}</code></div>
                                <td class="text-center">
                                    <span class="badge {{ $detalle->stock <= 5 ? 'bg-danger' : 'bg-primary' }} fs-6">
                                        {{ $detalle->stock }}
                                    </span>
                                </div>
                                <td class="text-center">
                                    <form action="{{ route('admin.sucursales.agregar.stock', $sucursal->cod_sucursal) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="cod_producto_variante" value="{{ $detalle->cod_producto_variante }}">
                                        <input type="number" name="stock" class="form-control d-inline" style="width: 80px;" value="{{ $detalle->stock }}" min="0">
                                        <button type="submit" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    </form>
                                </div>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay productos en stock en esta sucursal</div>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('admin.sucursales.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>
@endsection