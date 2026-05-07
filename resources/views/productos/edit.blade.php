<!-- SECCIÓN DE VARIANTES -->
<div class="card mt-3">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Variantes (Talla + Color + Stock)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="tabla-variantes">
                <thead class="table-secondary">
                    <tr>
                        <th>SKU</th>
                        <th>Talla</th>
                        <th>Color</th>
                        <th>Stock</th>
                        <th>Precio Extra</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($producto->variantes as $index => $variante)
                    <tr>
                        <td>
                            <input type="text" name="variantes[{{ $index }}][sku]" class="form-control" value="{{ $variante->sku }}">
                            <input type="hidden" name="variantes[{{ $index }}][id]" value="{{ $variante->id }}">
                        </td>
                        <td>
                            <select name="variantes[{{ $index }}][cod_talla]" class="form-select">
                                <option value="">Sin talla</option>
                                @foreach($tallas as $talla)
                                    <option value="{{ $talla->cod_talla }}" {{ $variante->cod_talla == $talla->cod_talla ? 'selected' : '' }}>
                                        {{ $talla->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="variantes[{{ $index }}][cod_color]" class="form-select">
                                <option value="">Sin color</option>
                                @foreach($colores as $color)
                                    <option value="{{ $color->cod_color }}" {{ $variante->cod_color == $color->cod_color ? 'selected' : '' }}>
                                        {{ $color->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="variantes[{{ $index }}][stock]" class="form-control" value="{{ $variante->stock }}" min="0">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="variantes[{{ $index }}][precio_extra]" class="form-control" value="{{ $variante->precio_extra }}" min="0">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm eliminar-variante">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <button type="button" class="btn btn-success btn-sm" id="agregar-variante">
            <i class="bi bi-plus-circle"></i> Agregar Variante
        </button>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('agregar-variante').addEventListener('click', function() {
        var tbody = document.querySelector('#tabla-variantes tbody');
        var index = tbody.children.length;
        var row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" name="variantes[${index}][sku]" class="form-control" placeholder="SKU"></td>
            <td>
                <select name="variantes[${index}][cod_talla]" class="form-select">
                    <option value="">Sin talla</option>
                    @foreach($tallas as $talla)
                        <option value="{{ $talla->cod_talla }}">{{ $talla->nombre }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="variantes[${index}][cod_color]" class="form-select">
                    <option value="">Sin color</option>
                    @foreach($colores as $color)
                        <option value="{{ $color->cod_color }}">{{ $color->nombre }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="variantes[${index}][stock]" class="form-control" value="0" min="0"></td>
            <td><input type="number" step="0.01" name="variantes[${index}][precio_extra]" class="form-control" value="0" min="0"></td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm eliminar-variante"><i class="bi bi-trash"></i></button>
            </td>
        `;
        tbody.appendChild(row);
        
        row.querySelector('.eliminar-variante').addEventListener('click', function() {
            row.remove();
        });
    });
    
    document.querySelectorAll('.eliminar-variante').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('tr').remove();
        });
    });
</script>
@endpush