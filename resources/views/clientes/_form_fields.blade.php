@php
    $cliente = $cliente ?? null;
    $tipoDocumento = old('tipo_documento', $cliente?->tipo_documento ?? 'DNI');
    $tipoCobranza = old('tipo_cobranza', $cliente?->tipo_cobranza ?? 'CONTADO');
    $esDni = $tipoDocumento === 'DNI';
    $esCredito = $tipoCobranza === 'CREDITO';
@endphp

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Tipo de documento *</label>
        <select name="tipo_documento" id="tipo_documento" class="form-control form-select" onchange="
            var esDni = this.value === 'DNI';
            document.getElementById('label_documento').textContent = esDni ? 'DNI *' : 'RUC *';
            document.getElementById('documento').setAttribute('maxlength', esDni ? 8 : 11);
            document.getElementById('documento').setAttribute('placeholder', esDni ? '8 dígitos' : '11 dígitos');
            document.getElementById('label_nombre').textContent = esDni ? 'Nombres y Apellidos *' : 'Razón Social *';
        ">
            <option value="DNI" {{ $esDni ? 'selected' : '' }}>DNI</option>
            <option value="RUC" {{ ! $esDni ? 'selected' : '' }}>RUC</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary" id="label_documento">{{ $esDni ? 'DNI *' : 'RUC *' }}</label>
        <input type="text" name="documento" id="documento" value="{{ old('documento', $cliente?->documento) }}" class="form-control" maxlength="{{ $esDni ? 8 : 11 }}" placeholder="{{ $esDni ? '8 dígitos' : '11 dígitos' }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary" id="label_nombre">{{ $esDni ? 'Nombres y Apellidos *' : 'Razón Social *' }}</label>
        <input type="text" name="nombre" value="{{ old('nombre', $cliente?->nombre) }}" class="form-control">
    </div>

    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Persona de contacto</label>
        <input type="text" name="contacto" value="{{ old('contacto', $cliente?->contacto) }}" class="form-control" placeholder="Nombre de quien coordina compras/pagos">
    </div>
    <div class="col-md-3 mb-3">
        <label class="label text-secondary">Teléfono</label>
        <input type="text" name="telefono" value="{{ old('telefono', $cliente?->telefono) }}" class="form-control">
    </div>
    <div class="col-md-3 mb-3">
        <label class="label text-secondary">WhatsApp</label>
        <input type="text" name="whatsapp" value="{{ old('whatsapp', $cliente?->whatsapp) }}" class="form-control" placeholder="Para enviar cotizaciones">
    </div>

    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Email</label>
        <input type="email" name="email" value="{{ old('email', $cliente?->email) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Dirección</label>
        <input type="text" name="direccion" value="{{ old('direccion', $cliente?->direccion) }}" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Tipo de cobranza *</label>
        <select name="tipo_cobranza" class="form-control form-select" onchange="document.getElementById('credito-box').classList.toggle('d-none', this.value !== 'CREDITO')">
            <option value="CONTADO" {{ ! $esCredito ? 'selected' : '' }}>Al contado</option>
            <option value="CREDITO" {{ $esCredito ? 'selected' : '' }}>Al crédito</option>
        </select>
    </div>
    <div class="col-md-8 mb-3 {{ $esCredito ? '' : 'd-none' }}" id="credito-box">
        <div class="row">
            <div class="col-md-6">
                <label class="label text-secondary">Línea de crédito (S/)</label>
                <input type="number" step="0.01" min="0" name="linea_credito" value="{{ old('linea_credito', $cliente?->linea_credito) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="label text-secondary">Días de crédito</label>
                <input type="number" min="0" name="dias_credito" value="{{ old('dias_credito', $cliente?->dias_credito) }}" class="form-control" placeholder="Ej. 30">
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="form-check">
            <input type="checkbox" name="es_agente_retencion" value="1" class="form-check-input" id="es_agente_retencion" {{ old('es_agente_retencion', $cliente?->es_agente_retencion) ? 'checked' : '' }}>
            <label class="form-check-label" for="es_agente_retencion">Es agente de retención</label>
        </div>
    </div>
    @if ($cliente)
        <div class="col-md-6 mb-3">
            <div class="form-check">
                <input type="checkbox" name="activo" value="1" class="form-check-input" id="activo" {{ old('activo', $cliente->activo) ? 'checked' : '' }}>
                <label class="form-check-label" for="activo">Cliente activo</label>
            </div>
        </div>
    @endif
</div>
