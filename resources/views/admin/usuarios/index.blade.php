@extends('layouts.admin')

@section('title', 'Usuarios')

@section('header', 'Gestión de Usuarios')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nuevo Usuario
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Cliente</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        @if($usuario->rol == 'admin')
                            <span class="badge bg-danger">Admin</span>
                        @else
                            <span class="badge bg-primary">Cliente</span>
                        @endif
                    </td>
                    <td>
                        @if($usuario->estado)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td>{{ $usuario->cliente->nombres ?? 'N/A' }} {{ $usuario->cliente->ap_paterno ?? '' }}</div>
                    <td>{{ $usuario->created_at->format('d/m/Y') }}</div>
                    <td>
                        <a href="{{ route('admin.usuarios.show', $usuario->id) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este usuario?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay usuarios registrados</div>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $usuarios->links() }}
</div>
@endsection