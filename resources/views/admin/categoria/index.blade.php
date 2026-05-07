@extends('layouts.admin')

@section('title', 'Categorías')

@section('header', 'Gestión de Categorías')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.categorias.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nueva Categoría
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categorias as $categoria)
            <tr>
                <td class="text-center">{{ $categoria->cod_categoria }}</div>
                <td>{{ $categoria->nombre }}</div>
                <td>{{ $categoria->descripcion ?? '-' }}</div>
                <td>
                    <a href="{{ route('admin.categorias.edit', $categoria->cod_categoria) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.categorias.destroy', $categoria->cod_categoria) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta categoría?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No hay categorías registradas</div>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $categorias->links() }}
</div>
@endsection