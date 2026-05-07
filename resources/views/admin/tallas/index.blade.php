@extends('layouts.admin')

@section('title', 'Tallas')

@section('header', 'Gestión de Tallas')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.tallas.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nueva Talla
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tallas as $talla)
                <tr>
                    <td>{{ $talla->cod_talla }}</td>
                    <td>{{ $talla->nombre }}</td>
                    <td>
                        <a href="{{ route('admin.tallas.edit', $talla->cod_talla) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.tallas.destroy', $talla->cod_talla) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta talla?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No hay tallas registradas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $tallas->links() }}
</div>
@endsection