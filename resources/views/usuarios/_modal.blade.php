@php
    $usuario = $usuario ?? null;
    $permisos = $permisos ?? config('module_permissions');
@endphp

<div class="modal-content" id="modalUsuarioContent">
    <form method="POST" action="{{ $usuario ? route('usuarios.update', $usuario) : route('usuarios.store') }}">
        @csrf
        @if ($usuario)
            @method('PUT')
            <input type="hidden" name="_usuario_id" value="{{ $usuario->id }}">
        @endif

        <div class="modal-header">
            <h5 class="modal-title">{{ $usuario ? 'Editar usuario' : 'Nuevo usuario' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @include('usuarios._form_fields', ['usuario' => $usuario, 'permisos' => $permisos])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
