<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cotización #{{ $cotizacion->id }}</title>
    <style>
        @php
            $company = $cotizacion->company;
            $colorPrimario = $company->color_primario ?? '#405189';
            $logoExiste = $company->logo_path && file_exists(public_path('storage/'.$company->logo_path));
            $qrExiste = $company->qr_pago_path && file_exists(public_path('storage/'.$company->qr_pago_path));
            $firmaExiste = $company->firma_path && file_exists(public_path('storage/'.$company->firma_path));
            $posicionLogo = $company->logo_posicion ?? 'izquierda';
        @endphp
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #222; }

        .encabezado { width: 100%; margin-bottom: 12px; }
        .encabezado td { vertical-align: top; }
        .logo { max-height: 60px; max-width: 180px; }
        .empresa-nombre { font-size: 15px; font-weight: bold; color: {{ $colorPrimario }}; margin: 4px 0 2px; }
        .empresa-dato { font-size: 10px; color: #555; margin: 0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .caja-folio { border: 2px solid {{ $colorPrimario }}; border-radius: 6px; padding: 10px 14px; text-align: center; display: inline-block; }
        .caja-folio .titulo { font-size: 15px; font-weight: bold; color: {{ $colorPrimario }}; margin: 0 0 6px; }
        .caja-folio .separador { border-top: 1px solid #ccc; margin: 0 0 6px; }
        .caja-folio p { margin: 0; font-size: 11px; color: #555; }

        .caja-cliente { border: 1px solid #bbb; border-radius: 6px; margin-bottom: 14px; }
        .tabla-datos { width: 100%; border-collapse: collapse; }
        .tabla-datos td { padding: 6px 10px; font-size: 11px; border-bottom: 1px solid #eee; }
        .tabla-datos tr:last-child td { border-bottom: none; }
        .etiqueta { color: #666; font-weight: bold; width: 12%; background-color: #f7f7f9; white-space: nowrap; }
        .valor { width: 21%; }

        table.items { width: 100%; border-collapse: collapse; margin-top: 4px; }
        table.items th { background-color: {{ $colorPrimario }}; color: #fff; padding: 7px 8px; text-align: left; font-size: 10px; text-transform: uppercase; }
        table.items td { border-bottom: 1px solid #eee; padding: 7px 8px; vertical-align: top; }
        .text-end { text-align: right; }

        .totales { width: 260px; margin-left: auto; margin-top: 12px; }
        .totales td { padding: 3px 0; }
        .totales tr.total-final td { border-top: 2px solid {{ $colorPrimario }}; font-size: 14px; font-weight: bold; padding-top: 6px; }

        .caja-pago { border: 1px solid #ddd; border-radius: 6px; padding: 10px 14px; margin-top: 16px; }
        .caja-pago .titulo { font-weight: bold; color: {{ $colorPrimario }}; margin: 0 0 8px; font-size: 12px; }
        .caja-pago .subtitulo { font-weight: bold; color: #666; margin: 0 0 6px; font-size: 10px; text-transform: uppercase; }
        .caja-pago td { vertical-align: top; }
        .text-muted { color: #999; }
        .qr-pago { max-width: 90px; max-height: 90px; }
        .badge-pago-movil { display: inline-block; padding: 4px 12px; border-radius: 10px; font-size: 11px; font-weight: bold; color: #fff; margin-bottom: 4px; }
        .badge-yape { background-color: #742284; }
        .badge-plin { background-color: #00c1a2; }

        .caja-terminos { margin-top: 14px; padding: 10px 14px; background-color: #f7f7f7; border-radius: 6px; font-size: 10px; color: #444; }
        .caja-terminos .titulo { font-weight: bold; color: #333; margin: 0 0 4px; font-size: 11px; }

        .firma { margin-top: 30px; text-align: center; }
        .firma img { max-height: 70px; }
        .firma .linea { border-top: 1px solid #999; width: 220px; margin: 4px auto 0; padding-top: 4px; font-size: 10px; color: #555; }

        .pie { margin-top: 20px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    @php
        $cajaFolio = '<div class="caja-folio">
            <p class="titulo">COTIZACIÓN</p>
            <div class="separador"></div>
            <p>N°: <strong>'.str_pad($cotizacion->id, 6, '0', STR_PAD_LEFT).'</strong></p>
        </div>';

        $bloqueEmpresa = '<td style="width: 58%;" class="'.($posicionLogo === 'derecha' ? 'text-right' : '').'">';
        if ($logoExiste) {
            $bloqueEmpresa .= '<img class="logo" src="'.public_path('storage/'.$company->logo_path).'" alt="Logo"><br>';
        }
        $bloqueEmpresa .= '<p class="empresa-nombre">'.e($company->razon_social).'</p>';
        $bloqueEmpresa .= '<p class="empresa-dato">RUC: '.e($company->ruc);
        if ($company->direccion) { $bloqueEmpresa .= ' · '.e($company->direccion); }
        if ($company->telefono) { $bloqueEmpresa .= ' · '.e($company->telefono); }
        $bloqueEmpresa .= '</p>';
        if ($company->email || $company->web) {
            $bloqueEmpresa .= '<p class="empresa-dato">'.e($company->email).' '.($company->email && $company->web ? '·' : '').' '.e($company->web).'</p>';
        }
        $bloqueEmpresa .= '</td>';
    @endphp

    <table class="encabezado">
        <tr>
            @if ($posicionLogo === 'derecha')
                <td style="width: 42%; text-align: left;">{!! $cajaFolio !!}</td>
                {!! $bloqueEmpresa !!}
            @else
                {!! $bloqueEmpresa !!}
                <td style="width: 42%; text-align: right;">{!! $cajaFolio !!}</td>
            @endif
        </tr>
    </table>

    <div class="caja-cliente">
        <table class="tabla-datos">
            <tr>
                <td class="etiqueta">Cliente:</td>
                <td class="valor">{{ $cotizacion->cliente->nombre }}</td>
                <td class="etiqueta">Tipo Doc:</td>
                <td class="valor">{{ $cotizacion->cliente->tipo_documento }}</td>
                <td class="etiqueta">Núm. Doc:</td>
                <td class="valor">{{ $cotizacion->cliente->documento }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Dirección:</td>
                <td class="valor" colspan="5">{{ $cotizacion->cliente->direccion ?? '-' }}</td>
            </tr>
            <tr>
                <td class="etiqueta">F. emisión:</td>
                <td class="valor">{{ $cotizacion->fecha->format('d/m/Y') }}</td>
                <td class="etiqueta">F. Vencimiento:</td>
                <td class="valor" colspan="3">{{ $cotizacion->fecha_vencimiento?->format('d/m/Y') ?? '-' }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Cel:</td>
                <td class="valor">{{ $cotizacion->cliente->telefono ?? '-' }}</td>
                <td class="etiqueta">E-Mail:</td>
                <td class="valor">{{ $cotizacion->cliente->email ?? '-' }}</td>
                <td class="etiqueta">Contacto:</td>
                <td class="valor">{{ $cotizacion->cliente->contacto ?? '-' }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Observación:</td>
                <td class="valor" colspan="5">{{ $cotizacion->observaciones ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 12%;">Código</th>
                <th style="width: 38%;">Detalle</th>
                <th style="width: 10%;" class="text-center">Cant.</th>
                <th style="width: 10%;" class="text-center">Uni.</th>
                <th style="width: 15%;" class="text-end">Precio unit.</th>
                <th style="width: 15%;" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cotizacion->items as $item)
                <tr>
                    <td>{{ $item->producto->sku ?? '-' }}</td>
                    <td>{{ $item->producto->nombre ?? '-' }}</td>
                    <td class="text-center">{{ number_format($item->cantidad, 2) }}</td>
                    <td class="text-center">{{ $item->producto->unidad_medida ?? '-' }}</td>
                    <td class="text-end">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                    <td class="text-end">S/ {{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td>Subtotal</td>
            <td class="text-end">S/ {{ number_format($cotizacion->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>IGV (18%)</td>
            <td class="text-end">S/ {{ number_format($cotizacion->igv, 2) }}</td>
        </tr>
        <tr class="total-final">
            <td>Total</td>
            <td class="text-end">S/ {{ number_format($cotizacion->total, 2) }}</td>
        </tr>
    </table>

    @if ($company->datos_bancarios || $qrExiste || $company->metodo_pago_movil)
        <div class="caja-pago">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 50%; border-right: 1px solid #eee; padding-right: 12px;">
                        <p class="subtitulo">Datos bancarios</p>
                        @if ($company->datos_bancarios)
                            {!! nl2br(e($company->datos_bancarios)) !!}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td style="width: 50%; padding-left: 12px;">
                        <p class="subtitulo">Pago electrónico</p>
                        @if ($company->metodo_pago_movil)
                            <table style="width: 100%;">
                                <tr>
                                    <td style="vertical-align: middle;">
                                        <span class="badge-pago-movil badge-{{ strtolower($company->metodo_pago_movil) }}">{{ $company->metodo_pago_movil }}</span><br>
                                        @if ($company->numero_pago_movil)
                                            <strong>{{ $company->numero_pago_movil }}</strong>
                                        @endif
                                    </td>
                                    @if ($qrExiste)
                                        <td class="text-center" style="width: 100px;">
                                            <img class="qr-pago" src="{{ public_path('storage/'.$company->qr_pago_path) }}" alt="QR de pago">
                                        </td>
                                    @endif
                                </tr>
                            </table>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    @endif

    @if ($company->terminos_condiciones)
        <div class="caja-terminos">
            <p class="titulo">Términos y condiciones</p>
            {!! nl2br(e($company->terminos_condiciones)) !!}
        </div>
    @endif

    @if ($firmaExiste)
        <div class="firma">
            <img src="{{ public_path('storage/'.$company->firma_path) }}" alt="Firma">
            <div class="linea">{{ $company->razon_social }}</div>
        </div>
    @endif

    <div class="pie">
        Cotización generada por {{ $cotizacion->usuario->name ?? '-' }} el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
