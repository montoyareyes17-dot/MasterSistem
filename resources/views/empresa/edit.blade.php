@extends('layouts.app')

@section('page-title', 'Mi Empresa')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <h5 class="mb-4">Datos y personalización</h5>

            <form method="POST" action="{{ route('empresa.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h6 class="text-secondary mb-3">Identidad</h6>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="label text-secondary">Razón social *</label>
                        <input type="text" name="razon_social" value="{{ old('razon_social', $company->razon_social) }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">RUC</label>
                        <input type="text" name="ruc" value="{{ old('ruc', $company->ruc) }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Dirección</label>
                        <input type="text" name="direccion" value="{{ old('direccion', $company->direccion) }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="label text-secondary">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $company->telefono) }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="label text-secondary">Email</label>
                        <input type="email" name="email" value="{{ old('email', $company->email) }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Sitio web</label>
                        <input type="text" name="web" value="{{ old('web', $company->web) }}" class="form-control" placeholder="www.tuempresa.com">
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="text-secondary mb-3">Formato de impresión</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Tipo de comprobante impreso *</label>
                        <select name="formato_impresion" class="form-control form-select">
                            @foreach (['A4' => 'Hoja A4', 'TICKET_80MM' => 'Ticket 80mm (tiquetera)', 'TICKET_58MM' => 'Ticket 58mm (tiquetera)'] as $valor => $etiqueta)
                                <option value="{{ $valor }}" {{ old('formato_impresion', $company->formato_impresion) === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        <small class="text-secondary">Define cómo se genera el PDF de Boletas, Facturas y Notas de venta.</small>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="text-secondary mb-3">Cotizaciones</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Moneda *</label>
                        <input type="text" name="moneda" value="{{ old('moneda', $company->moneda) }}" class="form-control" maxlength="3" placeholder="PEN, USD...">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Días de vigencia por defecto *</label>
                        <input type="number" name="dias_vigencia_cotizacion" min="1" max="365" value="{{ old('dias_vigencia_cotizacion', $company->dias_vigencia_cotizacion) }}" class="form-control">
                        <small class="text-secondary">Se usa para calcular la fecha de vencimiento al crear una cotización nueva.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Posición del logo en el PDF *</label>
                        <select name="logo_posicion" class="form-control form-select">
                            @foreach (['izquierda' => 'Izquierda', 'derecha' => 'Derecha'] as $valor => $etiqueta)
                                <option value="{{ $valor }}" {{ old('logo_posicion', $company->logo_posicion) === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="label text-secondary">Términos y condiciones (pie de página fijo en el PDF)</label>
                        <textarea name="terminos_condiciones" rows="3" class="form-control" placeholder="Ej. Precios no incluyen IGV. Validez de la cotización sujeta a stock. Garantía de 12 meses...">{{ old('terminos_condiciones', $company->terminos_condiciones) }}</textarea>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="text-secondary mb-3">Datos de pago</h6>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="label text-secondary">Datos bancarios (cuentas, CCI, etc.)</label>
                        <textarea name="datos_bancarios" rows="3" class="form-control" placeholder="Ej. BCP Cta Cte: 123-456789-0-12 a nombre de...">{{ old('datos_bancarios', $company->datos_bancarios) }}</textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Pago móvil</label>
                        <select name="metodo_pago_movil" id="metodoPagoMovilSelect" class="form-control form-select">
                            <option value="">Ninguno</option>
                            @foreach (['YAPE' => 'Yape', 'PLIN' => 'Plin'] as $valor => $etiqueta)
                                <option value="{{ $valor }}" {{ old('metodo_pago_movil', $company->metodo_pago_movil) === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Número Yape / Plin</label>
                        <input type="text" name="numero_pago_movil" value="{{ old('numero_pago_movil', $company->numero_pago_movil) }}" class="form-control" placeholder="987 654 321">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary d-block">Vista previa</label>
                        @php
                            $metodoPreview = old('metodo_pago_movil', $company->metodo_pago_movil);
                        @endphp
                        <span id="previewYape" class="badge p-2 fs-13 fw-bold {{ $metodoPreview === 'YAPE' ? '' : 'd-none' }}" style="background-color:#742284; color:#fff;">YAPE</span>
                        <span id="previewPlin" class="badge p-2 fs-13 fw-bold {{ $metodoPreview === 'PLIN' ? '' : 'd-none' }}" style="background-color:#00c1a2; color:#fff;">PLIN</span>
                        <span id="previewNinguno" class="text-secondary {{ $metodoPreview ? 'd-none' : '' }}">Selecciona un método para ver la vista previa.</span>
                    </div>

                    <div class="col-md-6 mb-3" id="campoQrPago" style="{{ old('metodo_pago_movil', $company->metodo_pago_movil) ? '' : 'display:none;' }}">
                        <label class="label text-secondary">QR de pago (Yape/Plin)</label>
                        @if ($company->qr_pago_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$company->qr_pago_path) }}" alt="QR de pago actual" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" name="qr_pago" accept="image/*" class="form-control">
                        <small class="text-secondary">Solo disponible si seleccionaste Yape o Plin como pago móvil.</small>
                    </div>
                </div>

                <script>
                    (function () {
                        var select = document.getElementById('metodoPagoMovilSelect');
                        var campoQr = document.getElementById('campoQrPago');
                        var previewYape = document.getElementById('previewYape');
                        var previewPlin = document.getElementById('previewPlin');
                        var previewNinguno = document.getElementById('previewNinguno');

                        select.addEventListener('change', function () {
                            campoQr.style.display = select.value ? '' : 'none';
                            if (!select.value) {
                                campoQr.querySelector('input[type="file"]').value = '';
                            }

                            previewYape.classList.toggle('d-none', select.value !== 'YAPE');
                            previewPlin.classList.toggle('d-none', select.value !== 'PLIN');
                            previewNinguno.classList.toggle('d-none', !!select.value);
                        });
                    })();
                </script>

                <hr class="my-4">
                <h6 class="text-secondary mb-3">Colores e imágenes</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Color primario *</label>
                        <input type="color" name="color_primario" value="{{ old('color_primario', $company->color_primario) }}" class="form-control form-control-color w-100">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Color secundario *</label>
                        <input type="color" name="color_secundario" value="{{ old('color_secundario', $company->color_secundario) }}" class="form-control form-control-color w-100">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Logo (para las cotizaciones y notas de venta en PDF)</label>
                        @if ($company->logo_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$company->logo_path) }}" alt="Logo actual" style="max-height: 80px;">
                            </div>
                        @endif
                        <input type="file" name="logo" accept="image/*" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Firma o sello digital (pie del PDF)</label>
                        @if ($company->firma_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$company->firma_path) }}" alt="Firma actual" style="max-height: 80px;">
                            </div>
                        @endif
                        <input type="file" name="firma" accept="image/*" class="form-control">
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="text-secondary mb-3">Facturación Electrónica (SUNAT)</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Modo *</label>
                        <select name="modo_sunat" class="form-control form-select">
                            <option value="beta" {{ old('modo_sunat', $company->modo_sunat) === 'beta' ? 'selected' : '' }}>Beta (pruebas)</option>
                            <option value="produccion" {{ old('modo_sunat', $company->modo_sunat) === 'produccion' ? 'selected' : '' }}>Producción</option>
                        </select>
                        <small class="text-danger">En modo Producción los comprobantes emitidos son legalmente vinculantes ante SUNAT.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Ubigeo (INEI, 6 dígitos) *</label>
                        <input type="text" name="ubigeo" maxlength="6" value="{{ old('ubigeo', $company->ubigeo) }}" class="form-control" placeholder="150101">
                        <small class="text-secondary">Código de departamento-provincia-distrito de tu dirección fiscal.</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Usuario SOL secundario</label>
                        <input type="text" name="usuario_sol" value="{{ old('usuario_sol', $company->usuario_sol) }}" class="form-control" placeholder="Usuario SOL con permiso de envío de CPE">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">Clave SOL</label>
                        <input type="password" name="clave_sol" class="form-control" placeholder="{{ $company->clave_sol ? 'Configurada (dejar en blanco para no cambiar)' : 'Sin configurar' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Certificado digital (.pfx / .p12)</label>
                        <input type="file" name="certificado" accept=".pfx,.p12" class="form-control">
                        <small class="text-secondary">{{ $company->certificado_path ? 'Ya hay un certificado cargado. Sube uno nuevo solo si necesitas reemplazarlo.' : 'Aún no se ha cargado ningún certificado.' }}</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Clave del certificado</label>
                        <input type="password" name="certificado_clave" class="form-control" placeholder="{{ $company->certificado_clave ? 'Configurada (dejar en blanco para no cambiar)' : 'Sin configurar' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Serie de Boletas</label>
                        <input type="text" name="serie_boleta" maxlength="4" value="{{ old('serie_boleta', $company->serie_boleta) }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Serie de Facturas</label>
                        <input type="text" name="serie_factura" maxlength="4" value="{{ old('serie_factura', $company->serie_factura) }}" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <small class="text-danger">Cambiar una serie después de haber emitido comprobantes puede generar conflictos de correlativo con SUNAT.</small>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary py-2 px-4 fw-medium rounded-3">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endsection
