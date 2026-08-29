<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Venta {{ $venta->numero }}</title>
    <style>
        @php
            $company = $venta->company;
            $colorPrimario = $company->color_primario ?? '#405189';
            $logoExiste = $company->logo_path && file_exists(public_path('storage/'.$company->logo_path));
            $firmaExiste = $company->firma_path && file_exists(public_path('storage/'.$company->firma_path));
            $posicionLogo = $company->logo_posicion ?? 'izquierda';
            $esDocumentoSunat = in_array($venta->tipo_documento, ['BOLETA', 'FACTURA'], true);
            $etiquetaDocumento = match ($venta->tipo_documento) {
                'FACTURA' => 'FACTURA ELECTRÓNICA',
                'BOLETA' => 'BOLETA DE VENTA ELECTRÓNICA',
                default => 'NOTA DE VENTA',
            };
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
        .caja-folio .ruc { font-size: 14px; font-weight: bold; color: #222; margin: 0 0 6px; }
        .caja-folio .titulo { font-size: 12px; font-weight: bold; color: {{ $colorPrimario }}; margin: 0 0 6px; }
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

        .totales { width: 280px; margin-left: auto; margin-top: 12px; border: 1px solid #ddd; border-radius: 6px; border-collapse: collapse; }
        .totales td { padding: 6px 10px; font-size: 11px; }
        .totales tr:not(:last-child) td { border-bottom: 1px solid #eee; }
        .totales tr.total-final td { background-color: {{ $colorPrimario }}; color: #fff; font-size: 13px; font-weight: bold; }

        .son-letras { margin-top: 8px; font-size: 11px; font-style: italic; color: #444; }

        .caja-inferior { width: 100%; margin-top: 18px; }
        .caja-inferior td { vertical-align: top; }
        .caja-cuentas { border: 1px solid #ddd; border-radius: 6px; padding: 10px 14px; }
        .caja-cuentas .titulo { font-weight: bold; color: {{ $colorPrimario }}; margin: 0 0 6px; font-size: 11px; text-transform: uppercase; }
        .qr-sunat { width: 90px; height: 90px; }

        .caja-sunat { margin-top: 12px; font-size: 10px; color: #555; }
        .badge-estado { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: bold; color: #fff; }
        .badge-aceptado { background-color: #16a34a; }
        .badge-rechazado, .badge-error { background-color: #dc2626; }
        .badge-pendiente, .badge-no_aplica { background-color: #6b7280; }

        .firma { margin-top: 30px; text-align: center; }
        .firma img { max-height: 70px; }
        .firma .linea { border-top: 1px solid #999; width: 220px; margin: 4px auto 0; padding-top: 4px; font-size: 10px; color: #555; }

        .pie { margin-top: 20px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    @php
        $cajaFolio = '<div class="caja-folio">
            <p class="ruc">RUC '.e($company->ruc).'</p>
            <div class="separador"></div>
            <p class="titulo">'.$etiquetaDocumento.'</p>
            <p><strong>'.e($venta->numero).'</strong></p>
        </div>';

        $bloqueEmpresa = '<td style="width: 58%;" class="'.($posicionLogo === 'derecha' ? 'text-right' : '').'">';
        if ($logoExiste) {
            $bloqueEmpresa .= '<img class="logo" src="'.public_path('storage/'.$company->logo_path).'" alt="Logo"><br>';
        }
        $bloqueEmpresa .= '<p class="empresa-nombre">'.e($company->razon_social).'</p>';
        if ($company->direccion) { $bloqueEmpresa .= '<p class="empresa-dato">'.e($company->direccion).'</p>'; }
        $bloqueEmpresa .= '<p class="empresa-dato">';
        if ($company->email) { $bloqueEmpresa .= e($company->email); }
        if ($company->telefono) { $bloqueEmpresa .= ($company->email ? ' · ' : '').'Teléfono: '.e($company->telefono); }
        $bloqueEmpresa .= '</p>';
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
                <td class="valor">{{ $venta->cliente->nombre }}</td>
                <td class="etiqueta">Tipo Doc:</td>
                <td class="valor">{{ $venta->cliente->tipo_documento }}</td>
                <td class="etiqueta">Núm. Doc:</td>
                <td class="valor">{{ $venta->cliente->documento }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Dirección:</td>
                <td class="valor" colspan="3">{{ $venta->cliente->direccion ?? '-' }}</td>
                <td class="etiqueta">Moneda:</td>
                <td class="valor">{{ $company->moneda === 'USD' ? 'Dólares' : 'Soles' }}</td>
            </tr>
            <tr>
                <td class="etiqueta">F. emisión:</td>
                <td class="valor">{{ $venta->fecha->format('d/m/Y') }}</td>
                <td class="etiqueta">C. Pago:</td>
                <td class="valor">{{ $venta->cliente->tipo_cobranza === 'CREDITO' ? 'Crédito' : 'Contado' }}</td>
                <td class="etiqueta">Almacén:</td>
                <td class="valor">{{ $venta->almacen->nombre }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Observación:</td>
                <td class="valor" colspan="5">{{ $venta->observaciones ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 10%;" class="text-center">Cant.</th>
                <th style="width: 10%;" class="text-center">Unidad</th>
                <th style="width: 40%;">Descripción</th>
                <th style="width: 15%;" class="text-end">P. Unit.</th>
                <th style="width: 15%;" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->items as $item)
                <tr>
                    <td class="text-center">{{ number_format($item->cantidad, 2) }}</td>
                    <td class="text-center">{{ $item->producto->unidad_medida ?? '-' }}</td>
                    <td>{{ $item->producto->sku ?? '-' }} - {{ $item->producto->nombre ?? '-' }}</td>
                    <td class="text-end">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                    <td class="text-end">S/ {{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td>Op. Gravadas</td>
            <td class="text-end">S/ {{ number_format($desglose['gravadas'], 2) }}</td>
        </tr>
        @if ($desglose['exoneradas'] > 0)
            <tr>
                <td>Op. Exoneradas</td>
                <td class="text-end">S/ {{ number_format($desglose['exoneradas'], 2) }}</td>
            </tr>
        @endif
        <tr>
            <td>IGV (18%)</td>
            <td class="text-end">S/ {{ number_format($desglose['igv'], 2) }}</td>
        </tr>
        <tr class="total-final">
            <td>Total a pagar</td>
            <td class="text-end">S/ {{ number_format($desglose['total'], 2) }}</td>
        </tr>
    </table>
    <p class="son-letras" style="text-align: right;">{{ $sonLetras }}</p>

    <table class="caja-inferior">
        <tr>
            <td style="width: 65%; padding-right: 12px;">
                @if ($company->datos_bancarios)
                    <div class="caja-cuentas">
                        <p class="titulo">Cuentas bancarias</p>
                        {!! nl2br(e($company->datos_bancarios)) !!}
                    </div>
                @endif

                @if ($esDocumentoSunat)
                    <div class="caja-sunat">
                        Estado SUNAT:
                        <span class="badge-estado badge-{{ strtolower($venta->estado_sunat) }}">{{ $venta->estado_sunat }}</span>
                        @if ($venta->hash_cdr)
                            · Hash: {{ $venta->hash_cdr }}
                        @endif
                    </div>
                @endif
            </td>
            <td style="width: 35%; text-align: center;">
                @if ($esDocumentoSunat && ($qr ?? null))
                    <img class="qr-sunat" src="{{ $qr }}" alt="QR SUNAT">
                    <p style="font-size: 9px; color: #777; margin: 4px 0 0;">Representación impresa de la {{ $venta->tipo_documento === 'FACTURA' ? 'Factura' : 'Boleta de Venta' }} Electrónica.</p>
                @endif
            </td>
        </tr>
    </table>

    @if ($firmaExiste)
        <div class="firma">
            <img src="{{ public_path('storage/'.$company->firma_path) }}" alt="Firma">
            <div class="linea">{{ $company->razon_social }}</div>
        </div>
    @endif

    <div class="pie">
        Venta registrada por {{ $venta->usuario->name ?? '-' }} el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
