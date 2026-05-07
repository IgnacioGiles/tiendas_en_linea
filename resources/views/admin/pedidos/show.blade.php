@extends('layouts.admin')

@section('title', 'Detalle Pedido')

@section('header', 'Detalle del Pedido #' . $venta->nro_venta)

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Información del Pedido</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>N° Pedido</th><td>{{ $venta->nro_venta }}</td></tr>
                    <tr><th>Fecha</th><td>{{ $venta->created_at->format('d/m/Y H:i') }}</td></tr>
                    <tr><th>Total</th><td class="fw-bold">Bs {{ number_format($venta->total, 2) }}</td></tr>
                    <tr><th>Método Pago</th><td>{{ $venta->metodo_pago ?? '-' }}</td></tr>
                    <tr><th>Dirección Envío</th><td>{{ $venta->direccion_envio ?? '-' }}</td></tr>
                    <tr>
                        <th>Estado</th>
                        <td>
                            <form action="{{ route('admin.pedidos.estado', $venta->nro_venta) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <select name="estado" class="form-select w-auto">
                                    <option value="pendiente" {{ $venta->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="completado" {{ $venta->estado == 'completado' ? 'selected' : '' }}>Completado</option>
                                    <option value="enviado" {{ $venta->estado == 'enviado' ? 'selected' : '' }}>Enviado</option>
                                    <option value="cancelado" {{ $venta->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
                            </form>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Cliente</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>CI</th><td>{{ $venta->cliente->ci ?? '-' }}</td></tr>
                    <tr><th>Nombre</th><td>{{ $venta->cliente->nombres ?? $venta->usuario->email ?? '-' }}</td></tr>
                    <tr><th>Teléfono</th><td>{{ $venta->cliente->nro_celular ?? '-' }}</td></tr>
                    <tr><th>Email</th><td>{{ $venta->cliente->correo ?? $venta->usuario->email ?? '-' }}</td></td>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Productos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-secondary">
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
                                @if($item->variante->talla) Talla: {{ $item->variante->talla->nombre }}<br> @endif
                                @if($item->variante->color) Color: {{ $item->variante->color->nombre }} @endif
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

<div class="mt-3">
    <a href="{{ route('admin.pedidos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
@endsection