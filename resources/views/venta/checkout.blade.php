@extends('layouts.app')

@section('title', 'Finalizar Compra')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8">📝 Finalizar Compra</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Formulario de checkout -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Datos de envío</h2>
                
                <form action="{{ route('venta.procesar') }}" method="POST" id="checkout-form">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="direccion_envio" class="block text-gray-700 font-medium mb-2">Dirección de envío *</label>
                        <textarea name="direccion_envio" 
                                  id="direccion_envio" 
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                  required>{{ old('direccion_envio', $cliente->direccion ?? '') }}</textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="nroCelular" class="block text-gray-700 font-medium mb-2">Número de celular</label>
                        <input type="text" 
                               name="nroCelular" 
                               id="nroCelular" 
                               value="{{ old('nroCelular', $cliente->nroCelular ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                               readonly>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2">Método de pago *</label>
                        <div class="space-y-3">
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="metodo_pago" value="efectivo" class="w-4 h-4 text-blue-500" required>
                                <span>💵 Efectivo contra entrega</span>
                            </label>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="metodo_pago" value="tarjeta" class="w-4 h-4 text-blue-500">
                                <span>💳 Tarjeta de crédito/débito</span>
                            </label>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="metodo_pago" value="transferencia" class="w-4 h-4 text-blue-500">
                                <span>🏦 Transferencia bancaria</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="border-t pt-4">
                        <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600 transition-smooth font-semibold">
                            ✅ Confirmar compra
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Resumen del pedido -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h2 class="text-xl font-bold mb-4">Resumen del pedido</h2>
                
                <div class="max-h-96 overflow-y-auto mb-4">
                    @foreach($carrito->detalles as $detalle)
                        <div class="flex justify-between py-2 border-b">
                            <div>
                                <p class="font-semibold">{{ $detalle->producto->nombre }}</p>
                                <p class="text-sm text-gray-500">{{ $detalle->cantidad }} x ${{ number_format($detalle->precio, 2) }}</p>
                            </div>
                            <p class="font-semibold">${{ number_format($detalle->precio * $detalle->cantidad, 2) }}</p>
                        </div>
                    @endforeach
                </div>
                
                <div class="border-t pt-4 space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal:</span>
                        <span class="font-semibold">${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Envío:</span>
                        <span class="font-semibold">
                            @if($envio > 0)
                                ${{ number_format($envio, 2) }}
                            @else
                                Gratis
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between text-lg font-bold pt-2 border-t">
                        <span>Total:</span>
                        <span class="text-blue-600">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
                
                <a href="{{ route('carrito.index') }}" class="block text-center text-blue-500 hover:text-blue-700 mt-4">
                    ← Volver al carrito
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#checkout-form').on('submit', function(e) {
            var metodoPago = $('input[name="metodo_pago"]:checked').val();
            if (!metodoPago) {
                e.preventDefault();
                showNotification('Selecciona un método de pago', 'error');
                return false;
            }
            
            var direccion = $('#direccion_envio').val().trim();
            if (!direccion) {
                e.preventDefault();
                showNotification('Ingresa una dirección de envío', 'error');
                return false;
            }
        });
    });
</script>
@endpush