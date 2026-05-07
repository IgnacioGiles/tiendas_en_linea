@extends('layouts.admin')

@section('title', 'Productos')

@section('header', 'Gestión de Productos')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <form action="" method="GET" class="d-flex">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar..." value="{{ request('buscar') }}">
        <button type="submit" class="btn btn-primary ms-2">Buscar</button>
    </form>
    <a href="{{ route('admin.productos.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nuevo Producto
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Marca</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
                <tr>
                    <td class="text-center">{{ $producto->cod_producto }}</div>
                    <td class="text-center">
                        @if($producto->imagen)
                            <img src="{{ asset('images/productos/' . $producto->imagen) }}" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                        @else
                            <span class="badge bg-secondary">Sin img</span>
                        @endif
                    </div>
                    <td>{{ $producto->nombre }}</div>
                    <td>{{ $producto->categoria->nombre ?? '-' }}</div>
                    <td>{{ $producto->marca->nombre ?? '-' }}</div>
                    <td>Bs {{ number_format($producto->precio, 2) }}</div>
                    <td class="text-center">
                        @if($producto->estado)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </div>
                    <td class="text-center">
                        <a href="{{ route('admin.productos.edit', $producto->cod_producto) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="{{ route('admin.productos.show', $producto->cod_producto) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('admin.productos.destroy', $producto->cod_producto) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este producto?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No hay productos registrados</div>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $productos->links() }}
</div>
@endsection