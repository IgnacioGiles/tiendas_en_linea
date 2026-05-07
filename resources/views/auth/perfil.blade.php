@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <i class="bi bi-person-circle fs-1"></i>
                <h5 class="mt-2">{{ $usuario->email }}</h5>
                <span class="badge bg-secondary">{{ $usuario->rol }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Mis Datos</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('perfil.actualizar') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nombres</label>
                            <input type="text" name="nombres" class="form-control" value="{{ $cliente->nombres ?? '' }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Apellido Paterno</label>
                            <input type="text" name="ap_paterno" class="form-control" value="{{ $cliente->ap_paterno ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Apellido Materno</label>
                            <input type="text" name="ap_materno" class="form-control" value="{{ $cliente->ap_materno ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Celular</label>
                            <input type="text" name="nro_celular" class="form-control" value="{{ $cliente->nro_celular ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Teléfono</label>
                            <input type="text" name="nro_telefono" class="form-control" value="{{ $cliente->nro_telefono ?? '' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar Perfil</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection