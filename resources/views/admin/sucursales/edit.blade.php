@extends('layouts.admin')

@section('title', 'Editar Sucursal')

@section('header', 'Editar Sucursal: ' . $sucursal->nombre)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.sucursales.update', $sucursal->cod_sucursal) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $sucursal->nombre }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dirección *</label>
                        <textarea name="direccion" class="form-control" rows="3" required>{{ $sucursal->direccion }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('admin.sucursales.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection