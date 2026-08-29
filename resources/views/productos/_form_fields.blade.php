@php
    $producto = $producto ?? null;
@endphp

<div class="row">
    @if ($producto)
        <div class="col-md-3 mb-3">
            <label class="label text-secondary">Código</label>
            <input type="text" value="{{ $producto->sku }}" class="form-control" disabled>
        </div>
        <div class="col-md-9 mb-3">
            <label class="label text-secondary">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $producto?->nombre) }}" class="form-control" placeholder="Nombre del producto">
        </div>
    @else
        <div class="col-md-12 mb-3">
            <label class="label text-secondary">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $producto?->nombre) }}" class="form-control" placeholder="Nombre del producto">
            <small class="text-secondary">El código se genera automáticamente al guardar (PROD0001, PROD0002...).</small>
        </div>
    @endif

    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Categoría</label>
        <input type="text" name="categoria" value="{{ old('categoria', $producto?->categoria) }}" class="form-control" placeholder="Ej. Tornillería">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Código de barras</label>
        <input type="text" name="codigo_barras" value="{{ old('codigo_barras', $producto?->codigo_barras) }}" class="form-control" placeholder="Opcional">
    </div>

    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Unidad de medida *</label>
        <select name="unidad_medida" class="form-control form-select">
            @foreach (config('unidades_medida') as $clave => $etiqueta)
                <option value="{{ $clave }}" {{ old('unidad_medida', $producto?->unidad_medida ?? 'UND') === $clave ? 'selected' : '' }}>
                    {{ $etiqueta }} ({{ $clave }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Precio de venta *</label>
        <input type="number" step="0.01" min="0" name="precio_venta" value="{{ old('precio_venta', $producto?->precio_venta) }}" class="form-control">
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Precio de costo</label>
        <input type="number" step="0.01" min="0" name="precio_costo" value="{{ old('precio_costo', $producto?->precio_costo) }}" class="form-control">
    </div>

    @if ($producto)
        <div class="col-md-6 mb-3">
            <label class="label text-secondary">Stock actual</label>
            <input type="text" value="{{ $producto->stock_actual }}" class="form-control" disabled>
            <small class="text-secondary">Se actualiza desde <strong>Inventario</strong> (ingresos/ajustes), no se edita aquí.</small>
        </div>
    @endif
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Stock mínimo *</label>
        <input type="number" step="0.01" min="0" name="stock_minimo" value="{{ old('stock_minimo', $producto?->stock_minimo ?? 0) }}" class="form-control">
        <small class="text-secondary">Se usará para alertar cuando el stock esté bajo.</small>
    </div>

    <div class="col-md-6 mb-3">
        <div class="form-check">
            <input type="checkbox" name="activo" value="1" class="form-check-input" id="activo" {{ old('activo', $producto?->activo ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="activo">Producto activo</label>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="form-check">
            <input type="checkbox" name="afecto_igv" value="1" class="form-check-input" id="afecto_igv" {{ old('afecto_igv', $producto?->afecto_igv ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="afecto_igv">Afecto a IGV</label>
        </div>
    </div>
</div>
