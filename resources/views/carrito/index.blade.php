@extends('layouts.app')

@section('title', 'Mi Carrito')

@section('content')
<h2 class="mb-4"><i class="bi bi-cart"></i> Mi Carrito</h2>

@if($detalles->isEmpty())
    <div class="alert alert-info text-center">
        <i class="bi bi-cart-x"></i> Tu carrito está vacío.
        <br>
        <a href="{{ route('productos.index') }}" class="btn btn-primary mt-3">Seguir Comprando</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Variante</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($detalles as $item)
                    @php 
                        $subtotal = $item->cantidad * $item->precio;
                        $total += $subtotal;
                    @endphp
                    <tr>
                        <td>{{ $item->variante->producto->nombre }}</div>
                        <td>
                            @if($item->variante->talla)
                                Talla: {{ $item->variante->talla->nombre }}<br>
                            @endif
                            @if($item->variante->color)
                                Color: {{ $item->variante->color->nombre }}
                            @endif
                        </div>
                        <td>
                            <form action="{{ route('carrito.actualizar', $item->id) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="cantidad" value="{{ $item->cantidad }}" 
                                       class="form-control" style="width: 80px;" min="1" onchange="this.form.submit()">
                            </form>
                        </div>
                        <td>Bs {{ number_format($item->precio, 2) }}</div>
                        <td>Bs {{ number_format($subtotal, 2) }}</div>
                        <td>
                            <a href="{{ route('carrito.eliminar', $item->id) }}" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar producto del carrito?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-dark">
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total:</td>
                    <td colspan="2" class="fw-bold">Bs {{ number_format($total, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Seguir Comprando
        </a>
        <div>
            <a href="{{ route('carrito.vaciar') }}" class="btn btn-danger me-2"
               onclick="return confirm('¿Vaciar carrito completamente?')">
                <i class="bi bi-cart-x"></i> Vaciar Carrito
            </a>
            <a href="{{ route('pago') }}" class="btn btn-success">
                <i class="bi bi-credit-card"></i> Proceder al Pago
            </a>
        </div>
    </div>
@endif
@endsection