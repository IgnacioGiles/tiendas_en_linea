@extends('layouts.admin')

@section('title', 'Colores')

@section('header', 'Gestión de Colores')

@push('styles')
<style>
    .color-muestra {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin-right: 8px;
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.colores.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nuevo Color
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Color</th>
                <th>Código Hex</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($colores as $color)
                <tr>
                    <td>{{ $color->cod_color }}</td>
                    <td>
                        <div class="color-muestra" @style(['background-color: ' . ($color->codigo_hex ?? '#cccccc')])></div>
                        {{ $color->nombre }}
                    </td>
                    <td>{{ $color->codigo_hex ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.colores.edit', $color->cod_color) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.colores.destroy', $color->cod_color) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este color?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No hay colores registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $colores->links() }}
</div>
@endsection