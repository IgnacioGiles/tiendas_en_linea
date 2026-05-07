@extends('layouts.admin')

@section('title', 'Gestión de Stock')

@section('header', 'Gestión de Inventario')

@push('styles')
<style>
    .badge-stock {
        font-size: 14px;
        padding: 8px 12px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-boxes"></i> Control de Stock</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-warning btn-sm" id="btnStockBajo">
                            <i class="bi bi-exclamation-triangle"></i> Stock Bajo
                        </button>
                        <button type="button" class="btn btn-success btn-sm" id="btnExportar">
                            <i class="bi bi-download"></i> Exportar
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchProducto" class="form-control" placeholder="Buscar por producto...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="filterStock" class="form-select">
                            <option value="all">Todos los stocks</option>
                            <option value="bajo">Stock bajo (≤ 5)</option>
                            <option value="critico">Stock crítico (≤ 10)</option>
                            <option value="normal">Stock normal (> 10)</option>
                            <option value="agotado">Agotados (0)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-secondary w-100" id="btnLimpiar">
                            <i class="bi bi-eraser"></i> Limpiar
                        </button>
                    </div>
                </div>

                <!-- Tarjetas de resumen -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Total Productos</h6>
                                        <h2>{{ $totalProductos ?? 0 }}</h2>
                                    </div>
                                    <i class="bi bi-box-seam fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Unidades en Stock</h6>
                                        <h2>{{ $totalUnidades ?? 0 }}</h2>
                                    </div>
                                    <i class="bi bi-cart-check fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Stock Bajo (≤5)</h6>
                                        <h2>{{ $stockBajo ?? 0 }}</h2>
                                    </div>
                                    <i class="bi bi-exclamation-triangle fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-danger">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Agotados</h6>
                                        <h2>{{ $agotados ?? 0 }}</h2>
                                    </div>
                                    <i class="bi bi-cart-x fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="tablaStock">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Marca</th>
                                <th>Talla</th>
                                <th>Color</th>
                                <th>SKU</th>
                                <th>Stock</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($variantes as $variante)
                            @php
                                $stock = $variante->stock;
                                $colorNombre = '-';
                                if(isset($variante->color) && $variante->color) {
                                    $colorNombre = $variante->color->nombre ?? '-';
                                }
                                $badgeClass = 'bg-success';
                                $icon = 'bi-check-circle';
                                $estadoTexto = 'Disponible';
                                $estadoClass = 'bg-success';
                                if($stock == 0) {
                                    $badgeClass = 'bg-danger';
                                    $icon = 'bi-x-circle';
                                    $estadoTexto = 'Agotado';
                                    $estadoClass = 'bg-danger';
                                } elseif($stock <= 5) {
                                    $badgeClass = 'bg-warning';
                                    $icon = 'bi-exclamation-triangle';
                                    $estadoTexto = '¡Poco stock!';
                                    $estadoClass = 'bg-warning text-dark';
                                } elseif($stock <= 10) {
                                    $badgeClass = 'bg-info';
                                    $icon = 'bi-info-circle';
                                    $estadoTexto = 'Stock limitado';
                                    $estadoClass = 'bg-info text-dark';
                                }
                            @endphp
                            <tr>
                                <td class="text-center">{{ $variante->id }}</div>
                                <td>
                                    <strong>{{ $variante->producto->nombre ?? '-' }}</strong>
                                    <br>
                                    <small class="text-muted">Cód: {{ $variante->producto->cod_producto ?? '-' }}</small>
                                </div>
                                <td>{{ $variante->producto->marca->nombre ?? '-' }}</div>
                                <td>{{ $variante->talla->nombre ?? '-' }}</div>
                                <td>{{ $colorNombre }}</div>
                                <td><code>{{ $variante->sku }}</code></div>
                                <td class="text-center">
                                    <span class="badge {{ $badgeClass }} badge-stock">
                                        <i class="bi {{ $icon }}"></i> {{ $stock }}
                                    </span>
                                </div>
                                <td class="text-center">
                                    <span class="badge {{ $estadoClass }}">{{ $estadoTexto }}</span>
                                </div>
                                <td class="text-center">
                                    <a href="{{ route('admin.stock.edit', $variante->id) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </a>
                                </div>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="mt-2">No hay variantes registradas</p>
                                    <small class="text-muted">Agrega variantes desde la edición de productos</small>
                                </div>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $variantes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Filtro búsqueda
    document.getElementById('searchProducto').addEventListener('keyup', function() {
        let filtro = this.value.toLowerCase();
        let filas = document.querySelectorAll('#tablaStock tbody tr');
        filas.forEach(fila => {
            if(fila.cells[1]) {
                let producto = fila.cells[1].innerText.toLowerCase();
                fila.style.display = producto.indexOf(filtro) > -1 ? '' : 'none';
            }
        });
    });
    
    // Filtro por stock
    document.getElementById('filterStock').addEventListener('change', function() {
        let tipo = this.value;
        let filas = document.querySelectorAll('#tablaStock tbody tr');
        filas.forEach(fila => {
            if(fila.cells[6]) {
                let stock = parseInt(fila.cells[6].innerText);
                let mostrar = false;
                if(tipo === 'all') mostrar = true;
                else if(tipo === 'bajo' && stock <= 5 && stock > 0) mostrar = true;
                else if(tipo === 'critico' && stock <= 10 && stock > 5) mostrar = true;
                else if(tipo === 'normal' && stock > 10) mostrar = true;
                else if(tipo === 'agotado' && stock === 0) mostrar = true;
                fila.style.display = mostrar ? '' : 'none';
            }
        });
    });
    
    // Botón Stock Bajo
    document.getElementById('btnStockBajo').addEventListener('click', function() {
        document.getElementById('filterStock').value = 'bajo';
        document.getElementById('filterStock').dispatchEvent(new Event('change'));
    });
    
    // Botón Exportar
    document.getElementById('btnExportar').addEventListener('click', function() {
        let tabla = document.getElementById('tablaStock');
        let html = tabla.outerHTML;
        let blob = new Blob([html], {type: 'text/html'});
        let link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'stock_' + new Date().toISOString().slice(0,19) + '.html';
        link.click();
    });
    
    // Limpiar filtros
    document.getElementById('btnLimpiar').addEventListener('click', function() {
        document.getElementById('searchProducto').value = '';
        document.getElementById('filterStock').value = 'all';
        let filas = document.querySelectorAll('#tablaStock tbody tr');
        filas.forEach(fila => fila.style.display = '');
    });
</script>
@endpush
@endsection