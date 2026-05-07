@extends('layouts.app')

@section('title', 'Pagar')

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Datos de Pago</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('pago.procesar') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" value="{{ $cliente->nombres ?? Auth::user()->email }}" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Dirección de Envío *</label>
                        <textarea name="direccion_envio" class="form-control" rows="3" required placeholder="Calle, número, ciudad, código postal"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Método de Pago *</label>
                        <select name="metodo_pago" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            <option value="transferencia">Transferencia Bancaria</option>
                            <option value="tarjeta">Tarjeta de Crédito/Débito</option>
                            <option value="qr">Pago con QR</option>
                            <option value="contraentrega">Contra Entrega</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Completar Compra
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Resumen del Pedido</h5>
            </div>
            <div class="card-body">
                @foreach($detalles as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>
                            {{ $item->variante->producto->nombre }}
                            @if($item->variante->talla)
                                <br><small class="text-muted">Talla: {{ $item->variante->talla->nombre }}</small>
                            @endif
                            @if($item->variante->color)
                                <br><small class="text-muted">Color: {{ $item->variante->color->nombre }}</small>
                            @endif
                            <br><small class="text-muted">Cantidad: {{ $item->cantidad }}</small>
                        </span>
                        <span>Bs {{ number_format($item->cantidad * $item->precio, 2) }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span class="text-primary">Bs {{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection