@php
    $compra = $compra ?? null;
@endphp

<div class="modal-content" id="modalCompraContent">
    <form method="POST" action="{{ route('compras.update', $compra) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="_compra_id" value="{{ $compra->id }}">

        <div class="modal-header">
            <h5 class="modal-title">Editar compra</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <p class="text-secondary fs-13">
                Solo puedes editar el número de documento, la fecha y las observaciones. El proveedor, almacén,
                productos, cantidades y costos ya afectaron el stock y no se pueden modificar aquí — si necesitas
                corregirlos, anula esta compra y registra una nueva.
            </p>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="label text-secondary">Número de documento *</label>
                    <input type="text" name="numero_documento" value="{{ old('numero_documento', $compra->numero_documento) }}" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="label text-secondary">Fecha *</label>
                    <input type="date" name="fecha" value="{{ old('fecha', $compra->fecha->format('Y-m-d')) }}" class="form-control">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="label text-secondary">Observaciones</label>
                    <input type="text" name="observaciones" value="{{ old('observaciones', $compra->observaciones) }}" class="form-control">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
