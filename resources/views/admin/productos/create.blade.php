@extends('layouts.admin')

@section('title', 'Crear Producto')

@section('header', 'Nuevo Producto')

@section('content')
<form method="POST" action="{{ route('admin.productos.store') }}">
    @csrf
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Información Básica</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="5"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre de la Imagen</label>
                        <input type="text" name="imagen" class="form-control" placeholder="Ej: zapatos.jpg">
                        <small class="text-muted">Las imágenes deben estar en: public/images/productos/</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Precio *</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Costo</label>
                            <input type="number" step="0.01" name="costo" class="form-control">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock *</label>
                            <input type="number" name="stock" class="form-control" value="10" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control" placeholder="SKU-001">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Clasificación</h5>
                </div>
                <div class="card-body">
                    <!-- Categoría -->
                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="cod_categoria" class="form-select">
                            <option value="">Seleccionar...</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->cod_categoria }}">{{ $cat->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Marca -->
                    <div class="mb-3">
                        <label class="form-label">Marca</label>
                        <select name="cod_marca" class="form-select">
                            <option value="">Seleccionar...</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->cod_marca }}">{{ $marca->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- GÉNERO -->
                    <div class="mb-3">
                        <label class="form-label">Género</label>
                        <select name="cod_genero" class="form-select">
                            <option value="">Seleccionar...</option>
                            @if(isset($generos) && $generos->count() > 0)
                                @foreach($generos as $genero)
                                    <option value="{{ $genero->cod_genero }}">{{ $genero->nombre }}</option>
                                @endforeach
                            @else
                                <option value="" disabled>No hay géneros registrados</option>
                            @endif
                        </select>
                    </div>
                    
                    <!-- Activo -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="estado" class="form-check-input" checked>
                            <label class="form-check-label">Activo</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        <button type="submit" class="btn btn-success">Guardar Producto</button>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
@endsection