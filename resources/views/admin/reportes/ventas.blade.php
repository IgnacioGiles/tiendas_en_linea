@extends('layouts.admin')

@section('title', 'Reporte de Ventas')

@section('header', 'Reporte de Ventas')

@section('content')
<div class="row mb-3">
    <div class="col-md-8">
        <form action="" method="GET" class="row g-2">
            <div class="col-md-3">
                <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}" placeholder="Fecha inicio">
            </div>
            <div class="col-md-3">
                <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}" placeholder="Fecha fin">
            </div>
            <div class="col-md-3">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="completado" {{ request('estado') == 'completado' ? 'selected' : '' }}>Completado</option>
                    <option value="enviado" {{ request('estado') == 'enviado' ? 'selected' : '' }}>Enviado</option>
                    <option value="cancelado" {{ request('estado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.reportes.ventas.exportar', request()->all()) }}" class="btn btn-success">
                    <i class="bi bi-download"></i> Exportar CSV
                </a>
                <a href="{{ route('admin.reportes.ventas.pdf', request()->all()) }}" class="btn btn-danger">
                    <i class="bi bi-file-pdf"></i> Exportar PDF
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6>Cantidad de Ventas</h6>
                <h3>{{ $totales['cantidad'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6>Total Recaudado</h6>
                <h3>Bs {{ number_format($totales['total'], 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h6>Promedio por Venta</h6>
                <h3>Bs {{ number_format($totales['promedio'], 2) }}</h3>
            </div>
        </div>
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
            @forelse($ventas as $venta)
            <tr>
                <td>#{{ $venta->nro_venta }}</div>
                <td>{{ $venta->cliente->nombres ?? $venta->usuario->email ?? 'N/A' }}</div>
                <td>Bs {{ number_format($venta->total, 2) }}</div>
                <td>{{ $venta->metodo_pago ?? '-' }}</div>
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
                </div>
                <td>{{ $venta->created_at->format('d/m/Y H:i') }}</div>
                <td class="text-center">
                    <a href="{{ route('admin.pedidos.show', $venta->nro_venta) }}" class="btn btn-info btn-sm" title="Ver Detalle">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.reportes.comprobante', $venta->nro_venta) }}" class="btn btn-danger btn-sm" title="Descargar Comprobante PDF" target="_blank">
                        <i class="bi bi-file-pdf"></i> PDF
                    </a>
                </div>
            </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay ventas registradas</div>
                </tr>
            @endforelse
        </tbody>
    </table>
    
</div>
<!-- ========== BOTONES ========== -->
<!-- BOTONES DE ACCIONES -->
<div class="row mb-3">
    <div class="col-md-12 text-end">
        <a href="{{ route('admin.sucursales.index') }}" class="btn btn-primary">
            <i class="bi bi-building"></i> Gestionar Sucursales
        </a>
        <a href="{{ route('admin.reportes.top.sucursales') }}" class="btn btn-warning">
            <i class="bi bi-trophy"></i> Top Sucursales
        </a>
        <a href="{{ route('admin.reportes.top.clientes') }}" class="btn btn-info">
            <i class="bi bi-trophy"></i> Top Clientes
        </a>
    </div>
</div>
<!-- ========== FIN BOTONES ========== -->

<div class="d-flex justify-content-center">
    {{ $ventas->links() }}
</div>
@endsection