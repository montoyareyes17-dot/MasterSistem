@php
    $almacenes = $almacenes ?? [];
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Tipo de movimiento *</label>
        <select name="tipo" class="form-control form-select" onchange="document.getElementById('ayuda-cantidad').textContent = this.value === 'ajuste' ? 'Usa un número negativo para reducir el stock.' : 'Cantidad a ingresar (siempre positiva).'">
            <option value="ingreso" {{ old('tipo') === 'ingreso' ? 'selected' : '' }}>Ingreso de stock</option>
            <option value="ajuste" {{ old('tipo') === 'ajuste' ? 'selected' : '' }}>Ajuste (corrección de inventario)</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Cantidad *</label>
        <input type="number" step="0.01" name="cantidad" value="{{ old('cantidad') }}" class="form-control">
        <small class="text-secondary" id="ayuda-cantidad">Cantidad a ingresar (siempre positiva).</small>
    </div>

    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Producto *</label>
        <div class="position-relative">
            <input type="text" id="productoBuscarInput" class="form-control" placeholder="Buscar por SKU o nombre..." autocomplete="off">
            <input type="hidden" name="producto_id" id="productoIdHidden" value="{{ old('producto_id') }}">
            <div id="productoResultados" class="list-group position-absolute w-100" style="z-index:1056; max-height:200px; overflow-y:auto; display:none;"></div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Almacén *</label>
        <select name="almacen_id" class="form-control form-select">
            <option value="">Selecciona un almacén</option>
            @foreach ($almacenes as $almacen)
                <option value="{{ $almacen->id }}" {{ (int) old('almacen_id', collect($almacenes)->count() === 1 ? collect($almacenes)->first()->id : '') === $almacen->id ? 'selected' : '' }}>
                    {{ $almacen->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="label text-secondary">Motivo / Referencia</label>
        <input type="text" name="motivo" value="{{ old('motivo') }}" class="form-control" placeholder="Ej. Compra a proveedor, conteo físico...">
    </div>
</div>

<script>
    (function () {
        var input = document.getElementById('productoBuscarInput');
        var hidden = document.getElementById('productoIdHidden');
        var resultados = document.getElementById('productoResultados');
        var debounceTimer = null;

        if (!input) {
            return;
        }

        function buscar(termino) {
            fetch('{{ route('productos.buscar') }}?q=' + encodeURIComponent(termino || ''))
                .then(function (respuesta) { return respuesta.json(); })
                .then(function (items) {
                    resultados.innerHTML = '';
                    if (!items.length) {
                        resultados.style.display = 'none';
                        return;
                    }
                    items.forEach(function (p) {
                        var boton = document.createElement('button');
                        boton.type = 'button';
                        boton.className = 'list-group-item list-group-item-action';
                        boton.textContent = p.nombre;
                        boton.addEventListener('click', function () {
                            input.value = p.nombre;
                            hidden.value = p.id;
                            resultados.style.display = 'none';
                        });
                        resultados.appendChild(boton);
                    });
                    resultados.style.display = 'block';
                });
        }

        input.addEventListener('input', function () {
            hidden.value = '';
            clearTimeout(debounceTimer);
            var termino = input.value;
            debounceTimer = setTimeout(function () { buscar(termino); }, 250);
        });

        input.addEventListener('focus', function () {
            if (resultados.children.length) {
                resultados.style.display = 'block';
            }
        });

        document.addEventListener('click', function (e) {
            if (e.target !== input && !resultados.contains(e.target)) {
                resultados.style.display = 'none';
            }
        });
    })();
</script>

