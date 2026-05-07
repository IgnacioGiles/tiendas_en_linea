@extends('layouts.admin')

@section('title', 'Productos Más Vendidos')

@section('header', 'Productos Más Vendidos')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <form action="" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}" placeholder="Fecha inicio">
            </div>
            <div class="col-md-4">
                <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}" placeholder="Fecha fin">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.reportes.productos') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Producto</th>
                <th>Talla</th>
                <th>Color</th>
                <th>SKU</th>
                <th>Unidades Vendidas</th>
                <th>Precio Unitario</th>
                <th>Total Recaudado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->producto->nombre }}</td>
                    <td>{{ $item->talla->nombre ?? '-' }}</td>
                    <td>{{ $item->color->nombre ?? '-' }}</td>
                    <td>{{ $item->sku }}</td>
                    <td><span class="badge bg-primary fs-6">{{ $item->total_vendido }}</span></td>
                    <td>Bs {{ number_format($item->precio + ($item->precio_extra ?? 0), 2) }}</td>
                    <td>Bs {{ number_format(($item->precio + ($item->precio_extra ?? 0)) * $item->total_vendido, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $productos->links() }}
</div>
@endsection