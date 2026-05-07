@extends('layouts.admin')

@section('title', 'Sucursales')

@section('header', 'Gestión de Sucursales')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.sucursales.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nueva Sucursal
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Productos en Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sucursales as $sucursal)
            <tr>
                <td class="text-center">{{ $sucursal->cod_sucursal }}</div>
                <td>{{ $sucursal->nombre }}</div>
                <td>{{ $sucursal->direccion }}</div>
                <td class="text-center">
                    <span class="badge bg-primary">{{ $sucursal->detalles_count }}</span>
                </div>
                <td>
                    <a href="{{ route('admin.sucursales.show', $sucursal->cod_sucursal) }}" class="btn btn-info btn-sm">
                        <i class="bi bi-eye"></i> Stock
                    </a>
                    <a href="{{ route('admin.sucursales.edit', $sucursal->cod_sucursal) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.sucursales.destroy', $sucursal->cod_sucursal) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta sucursal?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No hay sucursales registradas</div>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $sucursales->links() }}
</div>
@endsection