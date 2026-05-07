@extends('layouts.app')

@section('title', 'Detalle de Compra')

@section('content')
<div class="mb-3">
    <a href="{{ route('mis-compras') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver a Mis Compras
    </a>
</div>

<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Detalle del Pedido #{{ $venta->nro_venta }}</h4>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Información del Pedido</h5>
                <p>
                    <strong>Fecha:</strong> {{ $venta->created_at->format('d/m/Y H:i') }}<br>
                    <strong>Estado:</strong> 
                    @if($venta->estado == 'completado')
                        <span class="badge bg-success">Completado</span>
                    @elseif($venta->estado == 'pendiente')
                        <span class="badge bg-warning">Pendiente</span>
                    @else
                        <span class="badge bg-danger">{{ $venta->estado }}</span>
                    @endif
                    <br>
                    <strong>Método de Pago:</strong> {{ $venta->metodo_pago ?? 'N/A' }}<br>
                </p>
            </div>
            <div class="col-md-6">
                <h5>Dirección de Envío</h5>
                <p>{{ $venta->direccion_envio ?? 'No especificada' }}</p>
            </div>
        </div>
        
        <h5>Productos</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Variante</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($venta->detalles as $item)
                        @php $subtotal = $item->cantidad * $item->precio; $total += $subtotal; @endphp
                        <tr>
                            <td>{{ $item->variante->producto->nombre }}</td>
                            <td>
                                @if($item->variante->talla)
                                    Talla: {{ $item->variante->talla->nombre }}<br>
                                @endif
                                @if($item->variante->color)
                                    Color: {{ $item->variante->color->nombre }}
                                @endif
                            </td>
                            <td>{{ $item->cantidad }}</td>
                            <td>Bs {{ number_format($item->precio, 2) }}</td>
                            <td>Bs {{ number_format($subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Total:</td>
                        <td class="fw-bold">Bs {{ number_format($total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection