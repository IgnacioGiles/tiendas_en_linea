@extends('layouts.admin')

@section('title', 'Marcas')

@section('header', 'Gestión de Marcas')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.marcas.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nueva Marca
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
            @foreach($marcas as $marca)
                <tr>
                    <td>{{ $marca->cod_marca }}</td>
                    <td>{{ $marca->nombre }}</td>
                    <td>
                        <a href="{{ route('admin.marcas.edit', $marca->cod_marca) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.marcas.destroy', $marca->cod_marca) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta marca?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection