@extends('layouts.app')

@section('title', 'Mis Compras')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-8">📦 Mis Compras</h1>
    
    @if($ventas->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Venta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ventas as $venta)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-semibold">#{{ $venta->nroVenta }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-blue-600">
                                ${{ number_format($venta->total, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    {{ ucfirst($venta->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('venta.detalle', $venta->nroVenta) }}" 
                                   class="text-blue-500 hover:text-blue-700">
                                    Ver detalles →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">
            {{ $ventas->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-6xl mb-4">📦</div>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">Aún no has realizado compras</h2>
            <p class="text-gray-500 mb-6">Explora nuestros productos y haz tu primera compra</p>
            <a href="{{ route('productos.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition-smooth">
                Ver productos
            </a>
        </div>
    @endif
</div>
@endsection