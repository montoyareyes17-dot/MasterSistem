@extends('layouts.app')

@section('page-title', 'Nueva venta')

@section('content')
    <form method="POST" action="{{ route('ventas.store') }}">
        @csrf
        <input type="hidden" name="cotizacion_id" value="{{ old('cotizacion_id', $cotizacion?->id) }}">

        @if ($cotizacion)
            <div class="alert alert-info">Esta venta se generará a partir de la cotización #{{ $cotizacion->id }}.</div>
        @endif

        <div class="card bg-white border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <h5 class="mb-3">Datos de la venta</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Cliente *</label>
                        <select name="cliente_id" class="form-control form-select">
                            <option value="">Selecciona un cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ (int) old('cliente_id', $cotizacion?->cliente_id) === $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->documento }} - {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Almacén origen *</label>
                        <select name="almacen_id" class="form-control form-select">
                            <option value="">Selecciona un almacén</option>
                            @foreach ($almacenes as $almacen)
                                <option value="{{ $almacen->id }}" {{ (int) old('almacen_id', $almacenes->count() === 1 ? $almacenes->first()->id : '') === $almacen->id ? 'selected' : '' }}>
                                    {{ $almacen->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Fecha *</label>
                        <input type="date" name="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Tipo de documento *</label>
                        <select name="tipo_documento" class="form-control form-select">
                            <option value="NOTA_VENTA" {{ old('tipo_documento') === 'NOTA_VENTA' ? 'selected' : '' }}>Nota de venta</option>
                            <option value="BOLETA" {{ old('tipo_documento') === 'BOLETA' ? 'selected' : '' }}>Boleta de venta</option>
                            <option value="FACTURA" {{ old('tipo_documento') === 'FACTURA' ? 'selected' : '' }}>Factura de venta</option>
                        </select>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="label text-secondary">Observaciones</label>
                        <input type="text" name="observaciones" value="{{ old('observaciones') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-white border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Productos vendidos</h5>
                    <button type="button" id="btnAgregarItem" class="btn btn-outline-primary btn-sm">
                        <i class="ri-add-line"></i> Agregar producto
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th style="min-width: 260px;">Producto</th>
                                <th style="width: 140px;">Cantidad</th>
                                <th style="width: 160px;">Precio unitario (S/)</th>
                                <th style="width: 140px;">Subtotal</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                    </table>
                </div>

                <div class="text-end">
                    <span class="fs-16">Total estimado (referencial, el IGV se calcula al guardar): <strong>S/ <span id="totalEstimado">0.00</span></strong></span>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary py-2 px-4 fw-medium rounded-3">Registrar venta</button>
            <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary py-2 px-4 fw-medium rounded-3">Cancelar</a>
        </div>
    </form>

    <div class="modal fade" id="modalBuscarProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buscar producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="buscarProductoInput" class="form-control mb-3" placeholder="Escribe SKU o nombre...">
                    <div id="buscarProductoResultados" class="list-group" style="max-height: 320px; overflow-y: auto;"></div>
                </div>
            </div>
        </div>
    </div>

    @php
        $itemsCotizacionJs = $cotizacion ? $cotizacion->items->map(fn ($i) => [
            'producto_id' => $i->producto_id,
            'producto_nombre' => $i->producto ? $i->producto->sku.' - '.$i->producto->nombre : '',
            'cantidad' => $i->cantidad,
            'precio_unitario' => $i->precio_unitario,
        ]) : collect();
    @endphp

    <script>
        (function () {
            var itemsPrevios = @json(array_values(old('items', [])));
            var itemsCotizacion = @json($itemsCotizacionJs);
            var contador = 0;
            var tbody = document.getElementById('itemsBody');

            function aMonto(valor) {
                var numero = parseFloat(valor);
                return isNaN(numero) ? '' : numero.toFixed(2);
            }

            function agregarFila(valores) {
                valores = valores || {};
                var idx = contador++;
                var tr = document.createElement('tr');
                var nombreInicial = valores.producto_nombre || '';

                tr.innerHTML =
                    '<td>' +
                        '<div class="input-group input-group-sm">' +
                            '<input type="text" name="items[' + idx + '][producto_nombre]" class="form-control producto-nombre" placeholder="Selecciona un producto" value="' + nombreInicial.replace(/"/g, '&quot;') + '" readonly required>' +
                            '<button type="button" class="btn btn-outline-secondary btn-buscar-producto" title="Buscar en catálogo"><i class="ri-search-line"></i></button>' +
                        '</div>' +
                        '<input type="hidden" name="items[' + idx + '][producto_id]" class="producto-id-hidden" value="' + (valores.producto_id || '') + '">' +
                    '</td>' +
                    '<td><input type="number" step="0.01" min="0.01" name="items[' + idx + '][cantidad]" value="' + (valores.cantidad || '') + '" class="form-control cantidad"></td>' +
                    '<td><input type="number" step="0.01" min="0" name="items[' + idx + '][precio_unitario]" value="' + aMonto(valores.precio_unitario) + '" class="form-control precio"></td>' +
                    '<td><span class="subtotal-linea">0.00</span></td>' +
                    '<td><button type="button" class="btn btn-sm btn-outline-danger btn-quitar-fila"><i class="material-symbols-outlined fs-16">delete</i></button></td>';
                tbody.appendChild(tr);
            }

            function vincularProducto(tr, producto) {
                tr.querySelector('.producto-nombre').value = producto.nombre;
                tr.querySelector('.producto-id-hidden').value = producto.id;
                var precioInput = tr.querySelector('.precio');
                if (producto.precio_venta && !precioInput.value) {
                    precioInput.value = aMonto(producto.precio_venta);
                }
                recalcularTotales();
            }

            function recalcularTotales() {
                var total = 0;
                tbody.querySelectorAll('tr').forEach(function (tr) {
                    var cantidad = parseFloat(tr.querySelector('.cantidad').value) || 0;
                    var precio = parseFloat(tr.querySelector('.precio').value) || 0;
                    var subtotal = cantidad * precio;
                    tr.querySelector('.subtotal-linea').textContent = subtotal.toFixed(2);
                    total += subtotal;
                });
                document.getElementById('totalEstimado').textContent = total.toFixed(2);
            }

            document.getElementById('btnAgregarItem').addEventListener('click', function () {
                agregarFila();
                recalcularTotales();
            });

            tbody.addEventListener('input', function (e) {
                if (e.target.classList.contains('precio') || e.target.classList.contains('cantidad')) {
                    recalcularTotales();
                }
            });

            var filaProductoActual = null;
            var modalBuscarProductoEl = document.getElementById('modalBuscarProducto');
            var modalBuscarProducto = new bootstrap.Modal(modalBuscarProductoEl);
            var buscarProductoInput = document.getElementById('buscarProductoInput');
            var buscarProductoResultados = document.getElementById('buscarProductoResultados');
            var debounceTimer = null;

            function buscarProductos(termino) {
                fetch('{{ route('productos.buscar') }}?q=' + encodeURIComponent(termino))
                    .then(function (respuesta) { return respuesta.json(); })
                    .then(function (resultados) {
                        buscarProductoResultados.innerHTML = '';
                        if (!resultados.length) {
                            buscarProductoResultados.innerHTML = '<div class="text-secondary fs-13 p-2">Sin resultados.</div>';
                            return;
                        }
                        resultados.forEach(function (p) {
                            var item = document.createElement('button');
                            item.type = 'button';
                            item.className = 'list-group-item list-group-item-action';
                            item.textContent = p.nombre;
                            item.addEventListener('click', function () {
                                if (filaProductoActual) {
                                    vincularProducto(filaProductoActual, p);
                                }
                                modalBuscarProducto.hide();
                            });
                            buscarProductoResultados.appendChild(item);
                        });
                    });
            }

            buscarProductoInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                var termino = buscarProductoInput.value;
                debounceTimer = setTimeout(function () { buscarProductos(termino); }, 250);
            });

            tbody.addEventListener('click', function (e) {
                var btnBuscar = e.target.closest('.btn-buscar-producto');
                if (btnBuscar) {
                    filaProductoActual = btnBuscar.closest('tr');
                    buscarProductoInput.value = '';
                    buscarProductoResultados.innerHTML = '';
                    modalBuscarProducto.show();
                    setTimeout(function () { buscarProductoInput.focus(); }, 300);
                    return;
                }

                var btn = e.target.closest('.btn-quitar-fila');
                if (btn) {
                    btn.closest('tr').remove();
                    recalcularTotales();
                }
            });

            if (itemsPrevios.length) {
                itemsPrevios.forEach(function (item) { agregarFila(item); });
            } else if (itemsCotizacion.length) {
                itemsCotizacion.forEach(function (item) { agregarFila(item); });
            } else {
                agregarFila();
            }

            recalcularTotales();
        })();
    </script>
@endsection
