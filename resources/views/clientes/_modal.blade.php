@php
    $cliente = $cliente ?? null;
@endphp

<div class="modal-content" id="modalClienteContent">
    <form method="POST" action="{{ $cliente ? route('clientes.update', $cliente) : route('clientes.store') }}">
        @csrf
        @if ($cliente)
            @method('PUT')
            <input type="hidden" name="_cliente_id" value="{{ $cliente->id }}">
        @endif

        <div class="modal-header">
            <h5 class="modal-title">{{ $cliente ? 'Editar cliente' : 'Nuevo cliente' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @include('clientes._form_fields', ['cliente' => $cliente])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
