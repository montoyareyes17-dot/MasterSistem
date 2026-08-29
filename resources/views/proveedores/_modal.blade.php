@php
    $proveedor = $proveedor ?? null;
@endphp

<div class="modal-content" id="modalProveedorContent">
    <form method="POST" action="{{ $proveedor ? route('proveedores.update', $proveedor) : route('proveedores.store') }}">
        @csrf
        @if ($proveedor)
            @method('PUT')
            <input type="hidden" name="_proveedor_id" value="{{ $proveedor->id }}">
        @endif

        <div class="modal-header">
            <h5 class="modal-title">{{ $proveedor ? 'Editar proveedor' : 'Nuevo proveedor' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @include('proveedores._form_fields', ['proveedor' => $proveedor])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
