@extends('layouts.app')

@section('page-title', 'Nueva compra')

@section('content')
    <form method="POST" action="{{ route('compras.store') }}" id="formCompra" class="needs-validation" novalidate>
        @csrf

        <div class="card bg-white border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Importar XML del comprobante</h5>
                    <label class="btn btn-outline-primary btn-sm mb-0">
                        <i class="ri-file-upload-line"></i> Subir XML
                        <input type="file" id="xmlComprobanteInput" accept=".xml,text/xml,application/xml" class="d-none">
                    </label>
                </div>
                <p class="text-secondary fs-13 mb-2">
                    Sube el archivo XML de la factura/boleta electrónica que te envió el proveedor (formato UBL 2.1 SUNAT).
                    Se completarán automáticamente el proveedor (si su RUC ya está registrado), el tipo y número de
                    documento, la fecha, y el detalle de productos con cantidades y precios. Solo deberás verificar la
                    correspondencia de cada producto con tu catálogo.
                </p>
                <div id="xmlResultado" class="alert d-none mb-0" role="alert"></div>
            </div>
        </div>

        <div class="card bg-white border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <h5 class="mb-3">Datos de la compra</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Proveedor *</label>
                        <select name="proveedor_id" id="proveedorSelect" class="form-control form-select @error('proveedor_id') is-invalid @enderror" required>
                            <option value="">Selecciona un proveedor</option>
                            @foreach ($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" data-documento="{{ $proveedor->documento }}" {{ (int) old('proveedor_id') === $proveedor->id ? 'selected' : '' }}>
                                    {{ $proveedor->documento }} - {{ $proveedor->razon_social }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Almacén destino *</label>
                        <select name="almacen_id" class="form-control form-select @error('almacen_id') is-invalid @enderror" required>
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
                        <input type="date" name="fecha" id="fechaInput" value="{{ old('fecha', now()->format('Y-m-d')) }}" class="form-control @error('fecha') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Tipo de documento del proveedor *</label>
                        <select name="tipo_documento_proveedor" id="tipoDocumentoSelect" class="form-control form-select @error('tipo_documento_proveedor') is-invalid @enderror" required>
                            <option value="FACTURA" {{ old('tipo_documento_proveedor') === 'FACTURA' ? 'selected' : '' }}>Factura</option>
                            <option value="BOLETA" {{ old('tipo_documento_proveedor') === 'BOLETA' ? 'selected' : '' }}>Boleta</option>
                            <option value="GUIA" {{ old('tipo_documento_proveedor') === 'GUIA' ? 'selected' : '' }}>Guía de remisión</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Número de documento *</label>
                        <input type="text" name="numero_documento" id="numeroDocumentoInput" value="{{ old('numero_documento') }}" class="form-control @error('numero_documento') is-invalid @enderror" placeholder="Ej. F001-00123" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Observaciones</label>
                        <input type="text" name="observaciones" value="{{ old('observaciones') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-white border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Productos comprados</h5>
                    <button type="button" id="btnAgregarItem" class="btn btn-outline-primary btn-sm">
                        <i class="ri-add-line"></i> Agregar producto
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th style="width: 70px;">N°</th>
                                <th style="width: 200px;">Código</th>
                                <th style="min-width: 260px;">Producto</th>
                                <th style="width: 70px;">Cantidad</th>
                                <th style="width: 160px;">Costo unitario (S/)</th>
                                <th style="width: 140px;">Subtotal</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                    </table>
                </div>

                <div class="mb-2">
                    <div class="row justify-content-end g-2">
                        <div class="col-auto">
                            <label class="label text-secondary fs-13 mb-0">Subtotal (S/)</label>
                            <input type="text" id="subtotalCalculado" class="form-control form-control-sm" value="0.00" readonly>
                        </div>
                        <div class="col-auto">
                            <label class="label text-secondary fs-13 mb-0">IGV 18% (S/)</label>
                            <input type="text" id="igvCalculado" class="form-control form-control-sm" value="0.00" readonly>
                        </div>
                        <div class="col-auto">
                            <label class="label text-secondary fs-13 mb-0">Total (S/)</label>
                            <input type="text" id="totalCalculado" class="form-control form-control-sm fw-bold" value="0.00" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary py-2 px-4 fw-medium rounded-3">Registrar compra</button>
            <a href="{{ route('compras.index') }}" class="btn btn-outline-secondary py-2 px-4 fw-medium rounded-3">Cancelar</a>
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

    <div class="modal fade" id="modalNuevoProveedor" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary fs-13">
                        El RUC del comprobante importado no coincide con ningún proveedor registrado. Completa los datos
                        para registrarlo y continuar con la compra.
                    </p>
                    <div id="nuevoProveedorErrores" class="alert alert-danger d-none mb-3" role="alert"></div>
                    <div id="nuevoProveedorCampos">
                        @include('proveedores._form_fields', ['proveedor' => null])
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" id="btnGuardarNuevoProveedor" class="btn btn-primary">Guardar proveedor</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            // No se precarga el catálogo completo (puede tener miles de productos
            // con costos): se busca en el servidor bajo demanda. Este arreglo solo
            // guarda los productos creados desde este mismo formulario (botón
            // "Guardar como nuevo") para que queden disponibles sin recargar.
            var productosCreadosEnSesion = [];
            var itemsPrevios = @json(array_values(old('items', [])));
            var contador = 0;
            var tbody = document.getElementById('itemsBody');

            function buscarProductoPorId(id) {
                return productosCreadosEnSesion.find(function (p) { return String(p.id) === String(id); }) || null;
            }

            function aMonto(valor) {
                var numero = parseFloat(valor);
                return isNaN(numero) ? '' : numero.toFixed(2);
            }

            function actualizarPistaFila(tr) {
                var producto_id = tr.querySelector('.producto-id-hidden').value;
                var texto = tr.querySelector('.producto-nombre').value.trim();
                var pista = tr.querySelector('.pista-sin-match');
                pista.classList.toggle('d-none', !!producto_id || texto === '');
            }

            function agregarFila(valores, bloqueado) {
                valores = valores || {};
                bloqueado = !!bloqueado;
                var idx = contador++;
                var tr = document.createElement('tr');
                tr.dataset.bloqueado = bloqueado ? '1' : '0';

                var productoVinculado = valores.producto_id ? buscarProductoPorId(valores.producto_id) : null;
                var nombreInicial = productoVinculado
                    ? productoVinculado.nombre
                    : (valores.producto_nombre || valores.descripcion || '');
                var codigoInicial = productoVinculado ? (productoVinculado.sku || '') : (valores.codigo || '');
                var codigoSoloLectura = bloqueado || !!productoVinculado;

                tr.innerHTML =
                    '<td><input type="text" name="items[' + idx + '][numero_linea]" value="' + (valores.numero_linea || '') + '" class="form-control form-control-sm numero-linea" readonly></td>' +
                    '<td><input type="text" name="items[' + idx + '][codigo]" value="' + codigoInicial.toString().replace(/"/g, '&quot;') + '" class="form-control form-control-sm codigo" placeholder="SKU/código" ' + (codigoSoloLectura ? 'readonly' : '') + '></td>' +
                    '<td>' +
                        '<div class="input-group input-group-sm">' +
                            '<input type="text" name="items[' + idx + '][producto_nombre]" class="form-control producto-nombre" placeholder="Nombre del producto" value="' + nombreInicial.replace(/"/g, '&quot;') + '" required>' +
                            '<button type="button" class="btn btn-outline-secondary btn-buscar-producto" title="Buscar en catálogo"><i class="ri-search-line"></i></button>' +
                            '<button type="button" class="btn btn-outline-primary btn-guardar-producto" title="Crear como producto nuevo"><i class="ri-save-line"></i></button>' +
                        '</div>' +
                        '<input type="hidden" name="items[' + idx + '][producto_id]" class="producto-id-hidden" value="' + (valores.producto_id || '') + '">' +
                        '<div class="fs-12 text-warning mt-1 pista-sin-match d-none">No existe en el catálogo. Usa "Buscar" para asociarlo o "Guardar" para crearlo.</div>' +
                    '</td>' +
                    '<td><input type="number" step="0.01" min="0.01" name="items[' + idx + '][cantidad]" value="' + (valores.cantidad || '') + '" class="form-control cantidad" required></td>' +
                    '<td><input type="number" step="0.01" min="0" name="items[' + idx + '][costo_unitario]" value="' + aMonto(valores.costo_unitario) + '" class="form-control costo" required></td>' +
                    '<td><input type="text" class="form-control form-control-sm subtotal-linea" value="0.00" readonly></td>' +
                    '<td><button type="button" class="btn btn-sm btn-outline-danger btn-quitar-fila"><i class="material-symbols-outlined fs-16">delete</i></button></td>';
                tbody.appendChild(tr);
                actualizarPistaFila(tr);
                reindexarNombres();
                if (!valores.numero_linea) {
                    renumerarFilas();
                }
            }

            function vincularProducto(tr, producto) {
                tr.querySelector('.producto-nombre').value = producto.nombre;
                tr.querySelector('.producto-id-hidden').value = producto.id;
                var codigoInput = tr.querySelector('.codigo');
                codigoInput.value = producto.sku || '';
                codigoInput.readOnly = true;
                actualizarPistaFila(tr);
            }

            function renumerarFilas() {
                tbody.querySelectorAll('tr').forEach(function (tr, indice) {
                    tr.querySelector('.numero-linea').value = indice + 1;
                });
            }

            /**
             * Reescribe los atributos name="items[N]..." para que N sea siempre
             * consecutivo (0, 1, 2...) según el orden actual de filas. Si los
             * índices quedan con huecos (p. ej. tras quitar una fila del medio),
             * PHP recibe un array asociativo y old('items') se serializa como
             * objeto JSON en vez de array, rompiendo la restauración de datos
             * cuando el formulario vuelve por un error de validación.
             */
            function reindexarNombres() {
                tbody.querySelectorAll('tr').forEach(function (tr, indice) {
                    tr.querySelectorAll('[name]').forEach(function (campo) {
                        campo.name = campo.name.replace(/items\[\d+\]/, 'items[' + indice + ']');
                    });
                });
            }

            function limpiarFilas() {
                tbody.innerHTML = '';
            }

            function recalcularTotales() {
                var subtotalGeneral = 0;
                tbody.querySelectorAll('tr').forEach(function (tr) {
                    var cantidad = parseFloat(tr.querySelector('.cantidad').value) || 0;
                    var costo = parseFloat(tr.querySelector('.costo').value) || 0;
                    var subtotal = cantidad * costo;
                    tr.querySelector('.subtotal-linea').value = subtotal.toFixed(2);
                    subtotalGeneral += subtotal;
                });

                var igv = subtotalGeneral * 0.18;
                var total = subtotalGeneral + igv;

                document.getElementById('subtotalCalculado').value = subtotalGeneral.toFixed(2);
                document.getElementById('igvCalculado').value = igv.toFixed(2);
                document.getElementById('totalCalculado').value = total.toFixed(2);
            }

            document.getElementById('btnAgregarItem').addEventListener('click', function () {
                agregarFila();
            });

            tbody.addEventListener('input', function (e) {
                if (e.target.classList.contains('costo') || e.target.classList.contains('cantidad')) {
                    recalcularTotales();
                }
                if (e.target.classList.contains('producto-nombre')) {
                    var tr = e.target.closest('tr');
                    tr.querySelector('.producto-id-hidden').value = '';
                    if (tr.dataset.bloqueado !== '1') {
                        var codigoInput = tr.querySelector('.codigo');
                        codigoInput.readOnly = false;
                        codigoInput.value = '';
                    }
                    actualizarPistaFila(tr);
                }
            });

            tbody.addEventListener('blur', function (e) {
                if (e.target.classList.contains('costo') && e.target.value !== '') {
                    e.target.value = aMonto(e.target.value);
                }
            }, true);

            var filaProductoActual = null;
            var modalBuscarProductoEl = document.getElementById('modalBuscarProducto');
            var modalBuscarProducto = new bootstrap.Modal(modalBuscarProductoEl);
            var buscarProductoInput = document.getElementById('buscarProductoInput');
            var buscarProductoResultados = document.getElementById('buscarProductoResultados');

            function renderizarResultadosBusqueda(filtro) {
                fetch('{{ route('productos.buscar') }}?q=' + encodeURIComponent(filtro || ''))
                    .then(function (respuesta) { return respuesta.json(); })
                    .then(function (resultados) {
                        var coincidencias = resultados.map(function (p) {
                            return { id: p.id, sku: p.sku, nombre: p.nombre, costo: p.precio_costo };
                        });

                        buscarProductoResultados.innerHTML = '';
                        if (!coincidencias.length) {
                            buscarProductoResultados.innerHTML = '<div class="text-secondary fs-13 p-2">Sin resultados.</div>';
                            return;
                        }

                        coincidencias.forEach(function (p) {
                            var item = document.createElement('button');
                            item.type = 'button';
                            item.className = 'list-group-item list-group-item-action';
                            item.textContent = p.nombre;
                            item.addEventListener('click', function () {
                                if (!filaProductoActual) {
                                    return;
                                }
                                var costoInput = filaProductoActual.querySelector('.costo');
                                vincularProducto(filaProductoActual, p);
                                if (p.costo && !costoInput.value) {
                                    costoInput.value = aMonto(p.costo);
                                    recalcularTotales();
                                }
                                modalBuscarProducto.hide();
                            });
                            buscarProductoResultados.appendChild(item);
                        });
                    });
            }

            var debounceBusquedaProducto = null;
            buscarProductoInput.addEventListener('input', function () {
                clearTimeout(debounceBusquedaProducto);
                var termino = buscarProductoInput.value;
                debounceBusquedaProducto = setTimeout(function () { renderizarResultadosBusqueda(termino); }, 250);
            });

            tbody.addEventListener('click', function (e) {
                var btnBuscar = e.target.closest('.btn-buscar-producto');
                if (btnBuscar) {
                    filaProductoActual = btnBuscar.closest('tr');
                    buscarProductoInput.value = '';
                    renderizarResultadosBusqueda('');
                    modalBuscarProducto.show();
                    return;
                }

                var btnGuardar = e.target.closest('.btn-guardar-producto');
                if (btnGuardar) {
                    var fila = btnGuardar.closest('tr');
                    var nombreInput = fila.querySelector('.producto-nombre');
                    var nombre = nombreInput.value.trim();

                    if (!nombre) {
                        mostrarResultadoXml('Escribe el nombre del producto antes de guardarlo.', 'danger');
                        return;
                    }

                    var costoActual = parseFloat(fila.querySelector('.costo').value) || 0;
                    var formData = new FormData();
                    formData.append('nombre', nombre);
                    formData.append('unidad_medida', 'UND');
                    formData.append('precio_venta', costoActual);
                    formData.append('precio_costo', costoActual);
                    formData.append('stock_minimo', '0');
                    formData.append('activo', '1');
                    formData.append('afecto_igv', '1');

                    fetch('{{ route('productos.store') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    }).then(function (respuesta) {
                        return respuesta.json().then(function (datos) {
                            return { ok: respuesta.ok, datos: datos };
                        });
                    }).then(function (resultado) {
                        if (!resultado.ok) {
                            var errores = resultado.datos.errors
                                ? Object.values(resultado.datos.errors).flat().join(' ')
                                : (resultado.datos.message || 'No se pudo crear el producto.');
                            mostrarResultadoXml(errores, 'danger');
                            return;
                        }

                        var producto = resultado.datos;
                        var nombreCompleto = producto.sku + ' - ' + producto.nombre;
                        var productoRegistrado = { id: producto.id, sku: producto.sku, nombre: nombreCompleto, costo: producto.precio_costo };
                        productosCreadosEnSesion.push(productoRegistrado);

                        vincularProducto(fila, productoRegistrado);
                        mostrarResultadoXml('Producto "' + nombreCompleto + '" creado y asociado a la línea.', 'success');
                    }).catch(function () {
                        mostrarResultadoXml('Ocurrió un error al crear el producto.', 'danger');
                    });
                    return;
                }

                var btn = e.target.closest('.btn-quitar-fila');
                if (btn) {
                    btn.closest('tr').remove();
                    reindexarNombres();
                    renumerarFilas();
                    recalcularTotales();
                }
            });

            if (itemsPrevios.length) {
                itemsPrevios.forEach(function (item) { agregarFila(item); });
            } else {
                agregarFila();
            }

            recalcularTotales();

            document.getElementById('formCompra').addEventListener('submit', function (e) {
                var form = e.target;
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            });

            function mostrarResultadoXml(mensaje, tipo) {
                var el = document.getElementById('xmlResultado');
                el.className = 'alert alert-' + tipo + ' mb-0';
                el.innerHTML = mensaje;
            }

            document.getElementById('xmlComprobanteInput').addEventListener('change', function (e) {
                var archivo = e.target.files[0];
                if (!archivo) {
                    return;
                }

                var formData = new FormData();
                formData.append('xml', archivo);

                mostrarResultadoXml('Leyendo comprobante...', 'secondary');

                fetch('{{ route('compras.importar-xml') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData,
                }).then(function (respuesta) {
                    return respuesta.json().then(function (datos) {
                        return { ok: respuesta.ok, datos: datos };
                    });
                }).then(function (resultado) {
                    if (!resultado.ok) {
                        mostrarResultadoXml(resultado.datos.message || 'No se pudo leer el XML.', 'danger');
                        return;
                    }

                    var datos = resultado.datos;
                    var mensajes = [];

                    if (datos.tipo_documento) {
                        document.getElementById('tipoDocumentoSelect').value = datos.tipo_documento;
                    }

                    if (datos.numero_documento) {
                        document.getElementById('numeroDocumentoInput').value = datos.numero_documento;
                    }

                    if (datos.fecha_emision) {
                        document.getElementById('fechaInput').value = datos.fecha_emision;
                    }

                    if (datos.observaciones) {
                        document.querySelector('[name="observaciones"]').value = datos.observaciones;
                    }

                    if (datos.proveedor_encontrado) {
                        document.getElementById('proveedorSelect').value = datos.proveedor_id;
                        mensajes.push('Proveedor identificado por RUC ' + datos.ruc_emisor + '.');
                    } else {
                        mensajes.push(
                            'No hay ningún proveedor registrado con RUC ' + datos.ruc_emisor +
                            ' (' + datos.razon_social_emisor + '). Completa sus datos en la ventana para registrarlo.'
                        );
                        abrirModalNuevoProveedor(datos.ruc_emisor, datos.razon_social_emisor, datos.direccion_emisor);
                    }

                    if (datos.items && datos.items.length) {
                        limpiarFilas();
                        datos.items.forEach(function (item) {
                            agregarFila({
                                producto_id: item.producto_id,
                                cantidad: item.cantidad,
                                costo_unitario: item.precio_unitario,
                                descripcion: item.descripcion,
                                codigo: item.codigo,
                                numero_linea: item.numero_linea,
                            }, true);
                        });
                        recalcularTotales();
                        mensajes.push(datos.items.length + ' producto(s) importado(s) del comprobante. Total XML: S/ ' + Number(datos.total).toFixed(2) + '.');
                    }

                    mostrarResultadoXml(mensajes.join(' '), datos.proveedor_encontrado ? 'success' : 'warning');
                }).catch(function () {
                    mostrarResultadoXml('Ocurrió un error al procesar el archivo. Verifica que sea el XML original del comprobante.', 'danger');
                });
            });

            var modalNuevoProveedorEl = document.getElementById('modalNuevoProveedor');
            var modalNuevoProveedor = new bootstrap.Modal(modalNuevoProveedorEl);

            function abrirModalNuevoProveedor(ruc, razonSocial, direccion) {
                document.getElementById('nuevoProveedorErrores').classList.add('d-none');
                document.querySelector('[name="tipo_documento"]').value = 'RUC';
                document.getElementById('documento_prov').value = ruc || '';
                document.querySelector('[name="razon_social"]').value = razonSocial || '';
                document.querySelector('[name="direccion"]').value = direccion || '';
                modalNuevoProveedor.show();
            }

            document.getElementById('btnGuardarNuevoProveedor').addEventListener('click', function () {
                var campos = document.getElementById('nuevoProveedorCampos');
                var formData = new FormData();
                campos.querySelectorAll('input, select').forEach(function (campo) {
                    if (campo.type === 'checkbox') {
                        formData.append(campo.name, campo.checked ? '1' : '0');
                    } else if (campo.name) {
                        formData.append(campo.name, campo.value);
                    }
                });

                var erroresEl = document.getElementById('nuevoProveedorErrores');
                erroresEl.classList.add('d-none');

                fetch('{{ route('proveedores.store') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData,
                }).then(function (respuesta) {
                    return respuesta.json().then(function (datos) {
                        return { ok: respuesta.ok, datos: datos };
                    });
                }).then(function (resultado) {
                    if (!resultado.ok) {
                        var errores = resultado.datos.errors
                            ? Object.values(resultado.datos.errors).flat().join(' ')
                            : (resultado.datos.message || 'No se pudo guardar el proveedor.');
                        erroresEl.textContent = errores;
                        erroresEl.classList.remove('d-none');
                        return;
                    }

                    var proveedor = resultado.datos;
                    var select = document.getElementById('proveedorSelect');
                    var opcion = document.createElement('option');
                    opcion.value = proveedor.id;
                    opcion.dataset.documento = proveedor.documento;
                    opcion.textContent = proveedor.documento + ' - ' + proveedor.razon_social;
                    opcion.selected = true;
                    select.appendChild(opcion);

                    modalNuevoProveedor.hide();
                    mostrarResultadoXml('Proveedor "' + proveedor.razon_social + '" registrado y seleccionado.', 'success');
                }).catch(function () {
                    erroresEl.textContent = 'Ocurrió un error al guardar el proveedor.';
                    erroresEl.classList.remove('d-none');
                });
            });
        })();
    </script>
@endsection
