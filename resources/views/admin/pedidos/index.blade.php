@extends('layouts.admin')

@section('title', 'Pedidos')

@section('header', 'Gestión de Pedidos')

@section('content')
<div class="row mb-3">
    <div class="col-md-4">
        <form action="" method="GET" class="d-flex">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por N° Pedido o CI" value="{{ request('buscar') }}">
            <button type="submit" class="btn btn-primary ms-2">Buscar</button>
        </form>
    </div>
    <div class="col-md-3">
        <select name="estado" class="form-select" onchange="window.location.href='?estado='+this.value">
            <option value="">Todos los estados</option>
            <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="completado" {{ request('estado') == 'completado' ? 'selected' : '' }}>Completado</option>
            <option value="enviado" {{ request('estado') == 'enviado' ? 'selected' : '' }}>Enviado</option>
            <option value="cancelado" {{ request('estado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
        </select>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>N° Pedido</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Método Pago</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
                <tr>
                    <td>#{{ $venta->nro_venta }}</td>
                    <td>{{ $venta->cliente->nombres ?? $venta->usuario->email ?? 'N/A' }}</td>
                    <td>Bs {{ number_format($venta->total, 2) }}</td>
                    <td>{{ $venta->metodo_pago ?? '-' }}</td>
                    <td>
                        @if($venta->estado == 'completado')
                            <span class="badge bg-success">Completado</span>
                        @elseif($venta->estado == 'pendiente')
                            <span class="badge bg-warning">Pendiente</span>
                        @elseif($venta->estado == 'enviado')
                            <span class="badge bg-info">Enviado</span>
                        @else
                            <span class="badge bg-danger">Cancelado</span>
                        @endif
                    </td>
                    <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.pedidos.show', $venta->nro_venta) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $ventas->links() }}
</div>
@endsection