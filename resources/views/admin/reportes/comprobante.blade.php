<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Venta #{{ $venta->nro_venta }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; background: #fff; padding: 40px; font-size: 14px; }
        .container { max-width: 800px; margin: 0 auto; background: white; }
        .header { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 3px solid #1e3c72; }
        .logo { font-size: 28px; font-weight: bold; color: #1e3c72; margin-bottom: 5px; }
        .logo span { color: #e74c3c; }
        .subtitle { color: #666; font-size: 12px; }
        .titulo-comprobante { text-align: center; margin-bottom: 25px; }
        .titulo-comprobante h2 { background: #1e3c72; color: white; display: inline-block; padding: 8px 25px; border-radius: 30px; font-size: 18px; }
        .info-section { display: flex; justify-content: space-between; margin-bottom: 30px; flex-wrap: wrap; }
        .info-box { width: 48%; border: 1px solid #ddd; padding: 12px; border-radius: 8px; background: #f9f9f9; }
        .info-box h4 { margin-bottom: 10px; color: #1e3c72; border-left: 3px solid #e74c3c; padding-left: 10px; }
        .info-box p { margin: 5px 0; font-size: 12px; }
        .productos-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .productos-table th { background: #1e3c72; color: white; padding: 12px; text-align: left; font-size: 13px; }
        .productos-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .totales { text-align: right; margin-bottom: 30px; padding: 15px; background: #f9f9f9; border-radius: 8px; }
        .totales table { width: 300px; margin-left: auto; }
        .totales td { padding: 5px 10px; }
        .totales .grand-total { font-size: 18px; font-weight: bold; color: #e74c3c; }
        .pago-info { margin-bottom: 25px; padding: 12px; background: #e8f4fd; border-radius: 8px; text-align: center; }
        .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 11px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">PISADA <span>URBANA</span></div>
            <div class="subtitle">Calzado urbano de calidad</div>
            <div class="subtitle">Tel: (591) 69073636 | Email: info@pisadaurbana.com</div>
            <div class="subtitle">Santa Cruz - Bolivia</div>
        </div>
        
        <div class="titulo-comprobante">
            <h2>COMPROBANTE DE VENTA</h2>
        </div>
        
        <div class="info-section">
            <div class="info-box">
                <h4>DATOS DE LA TIENDA</h4>
                <p><strong>N° Comprobante:</strong> {{ str_pad($venta->nro_venta, 8, '0', STR_PAD_LEFT) }}</p>
                <p><strong>Fecha:</strong> {{ $venta->created_at->format('d/m/Y H:i:s') }}</p>
                <p><strong>NIT/CI:</strong> 8229045</p>
            </div>
            <div class="info-box">
                <h4>DATOS DEL CLIENTE</h4>
                <p><strong>Nombre:</strong> {{ $venta->cliente->nombres ?? $venta->usuario->email ?? 'N/A' }}</p>
                <p><strong>CI:</strong> {{ $venta->ci_cliente ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $venta->cliente->correo ?? $venta->usuario->email ?? 'N/A' }}</p>
                <p><strong>Teléfono:</strong> {{ $venta->cliente->nro_celular ?? 'N/A' }}</p>
            </div>
        </div>
        
        <table class="productos-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Variante</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($venta->detalles as $item)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->variante->producto->nombre }}</td>
                    <td>
                        @if($item->variante->talla) Talla: {{ $item->variante->talla->nombre }}<br>@endif
                        @if($item->variante->color) Color: {{ $item->variante->color->nombre }}@endif
                    </td>
                    <td>{{ $item->cantidad }}</td>
                    <td>Bs {{ number_format($item->precio, 2) }}</td>
                    <td>Bs {{ number_format($item->cantidad * $item->precio, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="totales">
            <table>
                <tr><td>SUB TOTAL:</td><td>Bs {{ number_format($venta->total, 2) }}</td></tr>
                <tr><td>DESCUENTO:</td><td>Bs 0.00</td></tr>
                <tr><td class="grand-total">TOTAL:</td><td class="grand-total">Bs {{ number_format($venta->total, 2) }}</td></tr>
            </table>
        </div>
        
        <div class="pago-info">
            <strong>Método de Pago:</strong> {{ $venta->metodo_pago ?? 'No especificado' }} |
            <strong>Estado:</strong> 
            @if($venta->estado == 'completado')
                <span style="color: green;">Completado</span>
            @elseif($venta->estado == 'pendiente')
                <span style="color: orange;">Pendiente</span>
            @else
                <span style="color: red;">{{ $venta->estado }}</span>
            @endif
        </div>
        
        @if($venta->direccion_envio)
        <div class="pago-info" style="background: #f0f0f0;">
            <strong>Dirección de Envío:</strong> {{ $venta->direccion_envio }}
        </div>
        @endif
        
        <div class="footer">
            <p>¡Gracias por tu compra! Este documento es un comprobante válido.</p>
        </div>
    </div>
</body>
</html>