@extends('layouts.admin')

@section('title', 'Editar Color')

@section('header', 'Editar Color: ' . $color->nombre)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.colores.update', $color->cod_color) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $color->nombre) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Código Hexadecimal</label>
                        <input type="text" name="codigo_hex" class="form-control" value="{{ old('codigo_hex', $color->codigo_hex) }}" placeholder="#FF0000">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('admin.colores.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection