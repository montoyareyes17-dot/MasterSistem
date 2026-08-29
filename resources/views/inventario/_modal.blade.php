<div class="modal-content" id="modalMovimientoContent">
    <form method="POST" action="{{ route('inventario.store') }}">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title">Nuevo movimiento de stock</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @include('inventario._form_fields', ['almacenes' => $almacenes])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>
