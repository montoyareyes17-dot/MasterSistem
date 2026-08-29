@php
    $producto = $producto ?? null;
@endphp

<div class="modal-content" id="modalProductoContent">
    <form method="POST" action="{{ $producto ? route('productos.update', $producto) : route('productos.store') }}">
        @csrf
        @if ($producto)
            @method('PUT')
            <input type="hidden" name="_producto_id" value="{{ $producto->id }}">
        @endif

        <div class="modal-header">
            <h5 class="modal-title">{{ $producto ? 'Editar producto' : 'Nuevo producto' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @include('productos._form_fields', ['producto' => $producto])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
