@php
    $proveedor = $proveedor ?? null;
    $tipoDocumento = old('tipo_documento', $proveedor?->tipo_documento ?? 'RUC');
    $esDni = $tipoDocumento === 'DNI';
@endphp

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Tipo de documento *</label>
        <select name="tipo_documento" class="form-control form-select" onchange="
            var esDni = this.value === 'DNI';
            document.getElementById('label_documento_prov').textContent = esDni ? 'DNI *' : 'RUC *';
            document.getElementById('documento_prov').setAttribute('maxlength', esDni ? 8 : 11);
            document.getElementById('documento_prov').setAttribute('placeholder', esDni ? '8 dígitos' : '11 dígitos');
        ">
            <option value="RUC" {{ ! $esDni ? 'selected' : '' }}>RUC</option>
            <option value="DNI" {{ $esDni ? 'selected' : '' }}>DNI</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary" id="label_documento_prov">{{ $esDni ? 'DNI *' : 'RUC *' }}</label>
        <input type="text" name="documento" id="documento_prov" value="{{ old('documento', $proveedor?->documento) }}" class="form-control" maxlength="{{ $esDni ? 8 : 11 }}" placeholder="{{ $esDni ? '8 dígitos' : '11 dígitos' }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Razón social / Nombre *</label>
        <input type="text" name="razon_social" value="{{ old('razon_social', $proveedor?->razon_social) }}" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Persona de contacto</label>
        <input type="text" name="contacto" value="{{ old('contacto', $proveedor?->contacto) }}" class="form-control">
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Teléfono</label>
        <input type="text" name="telefono" value="{{ old('telefono', $proveedor?->telefono) }}" class="form-control">
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">WhatsApp</label>
        <input type="text" name="whatsapp" value="{{ old('whatsapp', $proveedor?->whatsapp) }}" class="form-control">
    </div>

    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Email</label>
        <input type="email" name="email" value="{{ old('email', $proveedor?->email) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Dirección</label>
        <input type="text" name="direccion" value="{{ old('direccion', $proveedor?->direccion) }}" class="form-control">
    </div>

    @if ($proveedor)
        <div class="col-md-12 mb-3">
            <div class="form-check">
                <input type="checkbox" name="activo" value="1" class="form-check-input" id="activo" {{ old('activo', $proveedor->activo) ? 'checked' : '' }}>
                <label class="form-check-label" for="activo">Proveedor activo</label>
            </div>
        </div>
    @endif
</div>
