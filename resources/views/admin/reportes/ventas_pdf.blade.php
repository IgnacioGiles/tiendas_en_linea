<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            background: #fff;
            padding: 20px;
            font-size: 12px;
        }
        
        .container {
            width: 100%;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1e3c72;
        }
        
        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #1e3c72;
        }
        
        .logo span {
            color: #e74c3c;
        }
        
        .subtitle {
            color: #666;
            font-size: 10px;
        }
        
        .titulo {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .titulo h2 {
            background: #1e3c72;
            color: white;
            display: inline-block;
            padding: 5px 20px;
            border-radius: 20px;
            font-size: 14px;
        }
        
        .filtros {
            margin-bottom: 15px;
            padding: 8px;
            background: #f5f5f5;
            border-radius: 5px;
            font-size: 10px;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .card {
            width: 32%;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #ddd;
        }
        
        .card h4 {
            color: #1e3c72;
            margin-bottom: 5px;
            font-size: 12px;
        }
        
        .card h3 {
            font-size: 18px;
            color: #e74c3c;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        th {
            background: #1e3c72;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 10px;
        }
        
        td {
            padding: 6px;
            border-bottom: 1px solid #eee;
            font-size: 9px;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #888;
        }
        
        .badge-completado {
            background: #28a745;
            color: white;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 8px;
        }
        
        .badge-pendiente {
            background: #ffc107;
            color: black;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 8px;
        }
        
        .badge-cancelado {
            background: #dc3545;
            color: white;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">PISADA <span>URBANA</span></div>
            <div class="subtitle">Calzado urbano de calidad | Santa Cruz - Bolivia</div>
        </div>
        
        <div class="titulo">
            <h2>REPORTE DE VENTAS</h2>
        </div>
        
        <div class="filtros">
            <strong>Filtros:</strong>
            @if($filtros['fecha_inicio']) Inicio: {{ $filtros['fecha_inicio'] }} | @endif
            @if($filtros['fecha_fin']) Fin: {{ $filtros['fecha_fin'] }} | @endif
            @if($filtros['estado']) Estado: {{ $filtros['estado'] }} | @endif
            Fecha: {{ date('d/m/Y H:i:s') }}
        </div>
        
        <div class="row">
            <div class="card">
                <h4>Cantidad de Ventas</h4>
                <h3>{{ $totales['cantidad'] }}</h3>
            </div>
            <div class="card">
                <h4>Total Recaudado</h4>
                <h3>Bs {{ number_format($totales['total'], 2) }}</h3>
            </div>
            <div class="card">
                <h4>Promedio por Venta</h4>
                <h3>Bs {{ number_format($totales['promedio'], 2) }}</h3>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Método Pago</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ventas as $venta)
                <tr>
                    <td>{{ $venta->nro_venta }}</td>
                    <td>{{ $venta->cliente->nombres ?? $venta->usuario->email ?? 'N/A' }}</td>
                    <td>Bs {{ number_format($venta->total, 2) }}</td>
                    <td>{{ $venta->metodo_pago ?? '-' }}</td>
                    <td>
                        @if($venta->estado == 'completado')
                            <span class="badge-completado">Completado</span>
                        @elseif($venta->estado == 'pendiente')
                            <span class="badge-pendiente">Pendiente</span>
                        @else
                            <span class="badge-cancelado">{{ $venta->estado }}</span>
                        @endif
                    </td>
                    <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="footer">
            <p>Reporte generado automáticamente por PISADA URBANA</p>
        </div>
    </div>
</body>
</html>