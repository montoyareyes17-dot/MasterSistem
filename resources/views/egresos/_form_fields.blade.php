@php
    $egreso = $egreso ?? null;
@endphp

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Fecha *</label>
        <input type="date" name="fecha" value="{{ old('fecha', $egreso?->fecha?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="form-control">
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Categoría *</label>
        <select name="categoria" class="form-control form-select">
            <option value="">Selecciona...</option>
            @foreach (config('egreso_categorias') as $valor => $etiqueta)
                <option value="{{ $valor }}" {{ old('categoria', $egreso?->categoria) === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Método de pago *</label>
        <select name="metodo_pago" class="form-control form-select">
            <option value="">Selecciona...</option>
            @foreach (config('egreso_metodos_pago') as $valor => $etiqueta)
                <option value="{{ $valor }}" {{ old('metodo_pago', $egreso?->metodo_pago) === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-8 mb-3">
        <label class="label text-secondary">Descripción / Concepto *</label>
        <input type="text" name="descripcion" value="{{ old('descripcion', $egreso?->descripcion) }}" class="form-control" placeholder="Ej. Pago de alquiler local julio">
    </div>
    <div class="col-md-4 mb-3">
        <label class="label text-secondary">Monto (S/) *</label>
        <input type="number" step="0.01" min="0.01" name="monto" value="{{ old('monto', $egreso?->monto) }}" class="form-control">
    </div>

    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Beneficiario</label>
        <input type="text" name="beneficiario" value="{{ old('beneficiario', $egreso?->beneficiario) }}" class="form-control" placeholder="A quién se le pagó (opcional)">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Comprobante (boleta, factura, voucher)</label>
        @if ($egreso?->comprobante_path)
            <div class="mb-1">
                <a href="{{ asset('storage/'.$egreso->comprobante_path) }}" target="_blank" rel="noopener" class="fs-13">Ver comprobante actual</a>
            </div>
        @endif
        <input type="file" name="comprobante" accept="image/*,.pdf" class="form-control">
    </div>
</div>
