@extends('layouts.admin')

@section('title', 'Editar Stock')

@section('header', 'Editar Stock')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.stock.update', $variante->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Producto</label>
                        <input type="text" class="form-control" value="{{ $variante->producto->nombre ?? '-' }}" disabled>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Talla</label>
                            <input type="text" class="form-control" value="{{ $variante->talla->nombre ?? '-' }}" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Color</label>
                            <input type="text" class="form-control" value="{{ $variante->color->nombre ?? '-' }}" disabled>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text" class="form-control" value="{{ $variante->sku }}" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Stock Actual *</label>
                        <input type="number" name="stock" class="form-control" value="{{ $variante->stock }}" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Motivo del Cambio</label>
                        <input type="text" name="motivo" class="form-control" placeholder="Ej: Reabastecimiento, Ajuste, Devolución">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Actualizar Stock</button>
                    <a href="{{ route('admin.stock.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection