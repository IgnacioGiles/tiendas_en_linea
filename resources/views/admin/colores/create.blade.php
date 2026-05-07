@extends('layouts.admin')

@section('title', 'Nuevo Color')

@section('header', 'Nuevo Color')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.colores.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Rojo, Azul, Negro" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Código Hexadecimal</label>
                        <input type="text" name="codigo_hex" class="form-control" placeholder="#FF0000">
                        <small class="text-muted">Ejemplo: #FF0000 para rojo</small>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('admin.colores.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection