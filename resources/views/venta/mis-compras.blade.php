@extends('layouts.app')

@section('title', 'Mis Compras')

@section('content')
<h2 class="mb-4"><i class="bi bi-bag"></i> Mis Compras</h2>

@if($ventas->isEmpty())
    <div class="alert alert-info text-center">
        <i class="bi bi-inbox"></i> No has realizado ninguna compra aún.
    </div>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>N° Pedido</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ventas as $venta)
                <tr>
                    <td>#{{ $venta->nro_venta }}</div>
                    <td>{{ $venta->created_at->format('d/m/Y H:i') }}</div>
                    <td>Bs {{ number_format($venta->total, 2) }}</div>
                    <td>
                        @if($venta->estado == 'completado')
                            <span class="badge bg-success">Completado</span>
                        @elseif($venta->estado == 'pendiente')
                            <span class="badge bg-warning">Pendiente</span>
                        @else
                            <span class="badge bg-danger">{{ $venta->estado }}</span>
                        @endif
                    </div>
                    <td>
                        <a href="{{ route('venta.detalle', $venta->nro_venta) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i> Ver
                        </a>
                    </div>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $ventas->links() }}
    </div>
@endif
@endsection