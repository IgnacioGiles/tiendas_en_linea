@extends('layouts.app')

@section('title', 'Compra Exitosa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow text-center">
            <div class="card-body py-5">
                <i class="bi bi-check-circle-fill text-success fs-1"></i>
                <h2 class="mt-3">¡Gracias por tu compra!</h2>
                <p class="lead">Tu pedido ha sido procesado exitosamente.</p>
                
                <div class="alert alert-info mt-4">
                    <p><strong>Número de Pedido:</strong> #{{ $venta->nro_venta }}</p>
                    <p><strong>Total pagado:</strong> Bs {{ number_format($venta->total, 2) }}</p>
                    <p><strong>Fecha:</strong> {{ $venta->created_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('mis-compras') }}" class="btn btn-primary">
                        <i class="bi bi-bag"></i> Ver Mis Compras
                    </a>
                    <a href="{{ route('inicio') }}" class="btn btn-secondary">
                        <i class="bi bi-house"></i> Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection