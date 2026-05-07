@extends('layouts.admin')

@section('title', 'Editar Producto')

@section('header', 'Editar Producto: ' . $producto->nombre)

@section('content')
<form method="POST" action="{{ route('admin.productos.update', $producto->cod_producto) }}">
    @csrf
    @method('PUT')
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Información Básica</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="5">{{ old('descripcion', $producto->descripcion) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Imagen Actual</label>
                        @if($producto->imagen)
                            <div class="mb-2">
                                <img src="{{ asset('images/productos/' . $producto->imagen) }}" style="max-width: 150px; max-height: 150px; border-radius: 5px;">
                                <p class="text-muted small mt-1">Nombre actual: {{ $producto->imagen }}</p>
                            </div>
                        @else
                            <p class="text-muted">No hay imagen actual</p>
                        @endif
                        <label class="form-label">Cambiar Nombre de Imagen</label>
                        <input type="text" name="imagen" class="form-control" value="{{ old('imagen', $producto->imagen) }}" placeholder="Ej: zapatilla-negra.jpg">
                        <small class="text-muted">Las imágenes deben estar en: public/images/productos/</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Precio *</label>
                            <input type="number" step="0.01" name="precio" class="form-control" value="{{ $producto->precio }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Costo</label>
                            <input type="number" step="0.01" name="costo" class="form-control" value="{{ $producto->costo }}">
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
                                <option value="{{ $cat->cod_categoria }}" {{ $producto->cod_categoria == $cat->cod_categoria ? 'selected' : '' }}>
                                    {{ $cat->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Marca -->
                    <div class="mb-3">
                        <label class="form-label">Marca</label>
                        <select name="cod_marca" class="form-select">
                            <option value="">Seleccionar...</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->cod_marca }}" {{ $producto->cod_marca == $marca->cod_marca ? 'selected' : '' }}>
                                    {{ $marca->nombre }}
                                </option>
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
                                    <option value="{{ $genero->cod_genero }}" {{ $producto->cod_genero == $genero->cod_genero ? 'selected' : '' }}>
                                        {{ $genero->nombre }}
                                    </option>
                                @endforeach
                            @else
                                <option value="" disabled>No hay géneros registrados</option>
                            @endif
                        </select>
                    </div>
                    
                    <!-- Activo -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="estado" class="form-check-input" {{ $producto->estado ? 'checked' : '' }}>
                            <label class="form-check-label">Activo</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- VARIANTES -->
    <div class="card mt-3">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-boxes"></i> Variantes (Talla + Color + Stock)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tabla-variantes">
                    <thead class="table-secondary">
                        <tr>
                            <th>SKU</th>
                            <th>Talla</th>
                            <th>Color</th>
                            <th>Stock</th>
                            <th>Precio Extra</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($producto->variantes as $index => $variante)
                        <tr>
                            <td>
                                <input type="text" name="variantes[{{ $index }}][sku]" class="form-control" value="{{ $variante->sku }}">
                                <input type="hidden" name="variantes[{{ $index }}][id]" value="{{ $variante->id }}">
                            </td>
                            <td>
                                <select name="variantes[{{ $index }}][cod_talla]" class="form-select">
                                    <option value="">Sin talla</option>
                                    @foreach($tallas as $talla)
                                        <option value="{{ $talla->cod_talla }}" {{ $variante->cod_talla == $talla->cod_talla ? 'selected' : '' }}>
                                            {{ $talla->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="variantes[{{ $index }}][cod_color]" class="form-select">
                                    <option value="">Sin color</option>
                                    @foreach($colores as $color)
                                        <option value="{{ $color->cod_color }}" {{ $variante->cod_color == $color->cod_color ? 'selected' : '' }}>
                                            {{ $color->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="variantes[{{ $index }}][stock]" class="form-control" value="{{ $variante->stock }}" min="0">
                            </td>
                            <td>
                                <input type="number" step="0.01" name="variantes[{{ $index }}][precio_extra]" class="form-control" value="{{ $variante->precio_extra }}" min="0">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm eliminar-variante">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No hay variantes. Presiona "Agregar Variante" para crear una.
                                </div>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <button type="button" class="btn btn-success btn-sm mt-2" id="agregar-variante">
                <i class="bi bi-plus-circle"></i> Agregar Variante
            </button>
        </div>
    </div>
    
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

@push('scripts')
<script>
    var totalVariantes = parseInt("{{ $producto->variantes->count() }}");
    var contador = totalVariantes;
    
    document.getElementById('agregar-variante').onclick = function() {
        var tbody = document.querySelector('#tabla-variantes tbody');
        var fila = document.createElement('tr');
        
        fila.innerHTML = '<td><input type="text" name="nuevas_variantes[' + contador + '][sku]" class="form-control" placeholder="SKU"></td>' +
            '<td><select name="nuevas_variantes[' + contador + '][cod_talla]" class="form-select">' +
            '<option value="">Sin talla</option>' +
            '@foreach($tallas as $talla)<option value="{{ $talla->cod_talla }}">{{ $talla->nombre }}</option>@endforeach' +
            '</select></td>' +
            '<td><select name="nuevas_variantes[' + contador + '][cod_color]" class="form-select">' +
            '<option value="">Sin color</option>' +
            '@foreach($colores as $color)<option value="{{ $color->cod_color }}">{{ $color->nombre }}</option>@endforeach' +
            '</select></td>' +
            '<td><input type="number" name="nuevas_variantes[' + contador + '][stock]" class="form-control" value="0" min="0"></td>' +
            '<td><input type="number" step="0.01" name="nuevas_variantes[' + contador + '][precio_extra]" class="form-control" value="0" min="0"></td>' +
            '<td class="text-center"><button type="button" class="btn btn-danger btn-sm eliminar-fila"><i class="bi bi-trash"></i></button></td>';
        
        tbody.appendChild(fila);
        
        fila.querySelector('.eliminar-fila').onclick = function() {
            fila.remove();
        };
        
        contador++;
    };
    
    var botonesEliminar = document.querySelectorAll('.eliminar-variante');
    for (var i = 0; i < botonesEliminar.length; i++) {
        botonesEliminar[i].onclick = function() {
            this.closest('tr').remove();
        };
    }
</script>
@endpush
@endsection