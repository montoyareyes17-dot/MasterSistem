@php
    $egreso = $egreso ?? null;
@endphp

<div class="modal-content" id="modalEgresoContent">
    <form method="POST" action="{{ $egreso ? route('egresos.update', $egreso) : route('egresos.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($egreso)
            @method('PUT')
            <input type="hidden" name="_egreso_id" value="{{ $egreso->id }}">
        @endif

        <div class="modal-header">
            <h5 class="modal-title">{{ $egreso ? 'Editar egreso' : 'Nuevo egreso' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @include('egresos._form_fields', ['egreso' => $egreso])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
