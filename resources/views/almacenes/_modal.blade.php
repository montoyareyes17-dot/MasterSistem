@php
    $almacen = $almacen ?? null;
@endphp

<div class="modal-content" id="modalAlmacenContent">
    <form method="POST" action="{{ $almacen ? route('almacenes.update', $almacen) : route('almacenes.store') }}">
        @csrf
        @if ($almacen)
            @method('PUT')
            <input type="hidden" name="_almacen_id" value="{{ $almacen->id }}">
        @endif

        <div class="modal-header">
            <h5 class="modal-title">{{ $almacen ? 'Editar almacén' : 'Nuevo almacén' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @include('almacenes._form_fields', ['almacen' => $almacen])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
