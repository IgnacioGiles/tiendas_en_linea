@extends('layouts.admin')

@section('title', 'Dashboard')

@section('header', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Productos</h5>
                <h2>{{ $totalProductos }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Ventas</h5>
                <h2>{{ $totalVentas }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Usuarios</h5>
                <h2>{{ $totalUsuarios }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Carritos Activos</h5>
                <h2>{{ $totalCarritosActivos }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Ventas Recientes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr><th>N° Venta</th><th>Usuario</th><th>Total</th><th>Fecha</th><th>Estado</th></tr>
                        </thead>
                        <tbody>
                            @foreach($ventasRecientes as $venta)
                                <tr>
                                    <td>#{{ $venta->nro_venta }}</td>
                                    <td>{{ $venta->usuario->email ?? 'N/A' }}</td>
                                    <td>Bs {{ number_format($venta->total, 2) }}</td>
                                    <td>{{ $venta->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $venta->estado }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5>Productos con Stock Bajo</h5>
            </div>
            <div class="card-body">
                @foreach($productosBajoStock as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item->producto->nombre }}</span>
                        <span class="badge bg-warning">Stock: {{ $item->stock }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection