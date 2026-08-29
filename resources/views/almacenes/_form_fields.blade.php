@php
    $almacen = $almacen ?? null;
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Nombre *</label>
        <input type="text" name="nombre" value="{{ old('nombre', $almacen?->nombre) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Dirección</label>
        <input type="text" name="direccion" value="{{ old('direccion', $almacen?->direccion) }}" class="form-control">
    </div>
    <div class="col-md-12 mb-3">
        <div class="form-check">
            <input type="checkbox" name="es_principal" value="1" class="form-check-input" id="es_principal" {{ old('es_principal', $almacen?->es_principal) ? 'checked' : '' }}>
            <label class="form-check-label" for="es_principal">Almacén principal</label>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <div class="form-check">
            <input type="checkbox" name="activo" value="1" class="form-check-input" id="activo" {{ old('activo', $almacen?->activo ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="activo">Almacén activo</label>
        </div>
    </div>
</div>
