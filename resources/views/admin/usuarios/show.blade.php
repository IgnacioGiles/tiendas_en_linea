@extends('layouts.admin')

@section('title', 'Detalle Usuario')

@section('header', 'Detalle del Usuario')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Datos de Usuario</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>ID</th><td>{{ $usuario->id }}</td></tr>
                    <tr><th>Email</th><td>{{ $usuario->email }}</td></tr>
                    <tr><th>Rol</th><td>
                        @if($usuario->rol == 'admin')
                            <span class="badge bg-danger">Administrador</span>
                        @else
                            <span class="badge bg-primary">Cliente</span>
                        @endif
                    </td></tr>
                    <tr><th>Estado</th><td>
                        @if($usuario->estado)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </td></tr>
                    <tr><th>Registro</th><td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Datos del Cliente</h5>
            </div>
            <div class="card-body">
                @if($usuario->cliente)
                    <table class="table table-bordered">
                        <tr><th>CI</th><td>{{ $usuario->cliente->ci }}</td></tr>
                        <tr><th>Nombres</th><td>{{ $usuario->cliente->nombres }}</td></tr>
                        <tr><th>Apellido Paterno</th><td>{{ $usuario->cliente->ap_paterno ?? '-' }}</td></tr>
                        <tr><th>Apellido Materno</th><td>{{ $usuario->cliente->ap_materno ?? '-' }}</td></tr>
                        <tr><th>Celular</th><td>{{ $usuario->cliente->nro_celular ?? '-' }}</td></tr>
                        <tr><th>Teléfono</th><td>{{ $usuario->cliente->nro_telefono ?? '-' }}</td></tr>
                    </table>
                @else
                    <p class="text-muted">No es un cliente registrado</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <form action="{{ route('admin.usuarios.cambiar-rol', $usuario->id) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-warning">
            <i class="bi bi-arrow-repeat"></i> Cambiar a {{ $usuario->rol == 'admin' ? 'Cliente' : 'Admin' }}
        </button>
    </form>
    
    <form action="{{ route('admin.usuarios.estado', $usuario->id) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-info">
            <i class="bi bi-power"></i> {{ $usuario->estado ? 'Desactivar' : 'Activar' }}
        </button>
    </form>
    
    <form action="{{ route('admin.usuarios.reset-password', $usuario->id) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-secondary" onclick="return confirm('¿Resetear contraseña a 12345678?')">
            <i class="bi bi-key"></i> Resetear Password
        </button>
    </form>
    
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection