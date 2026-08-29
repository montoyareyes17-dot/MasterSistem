<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Venta {{ $venta->numero }}</title>
    <style>
        @php
            $company = $venta->company;
            $esDocumentoSunat = in_array($venta->tipo_documento, ['BOLETA', 'FACTURA'], true);
            $etiquetaDocumento = match ($venta->tipo_documento) {
                'FACTURA' => 'FACTURA ELECTRÓNICA',
                'BOLETA' => 'BOLETA DE VENTA ELECTRÓNICA',
                default => 'NOTA DE VENTA',
            };
        @endphp
        * { box-sizing: border-box; }
        body { font-family: 'Helvetica', sans-serif; font-size: 9px; color: #000; width: 100%; margin: 0; padding: 4mm; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .mb-1 { margin-bottom: 2mm; }
        .mb-2 { margin-bottom: 4mm; }
        .separador { border-top: 1px dashed #000; margin: 2mm 0; }
        .empresa-nombre { font-size: 11px; font-weight: bold; margin: 0 0 1mm; }
        .empresa-dato { font-size: 8px; margin: 0; }
        .titulo-doc { font-size: 10px; font-weight: bold; margin: 2mm 0 1mm; }

        table.items { width: 100%; border-collapse: collapse; font-size: 8px; }
        table.items th { border-bottom: 1px solid #000; padding: 1mm 0; text-align: left; }
        table.items td { padding: 1mm 0; vertical-align: top; }

        table.totales { width: 100%; font-size: 9px; margin-top: 2mm; }
        table.totales td { padding: 0.5mm 0; }
        table.totales tr.total-final td { font-weight: bold; font-size: 10px; border-top: 1px solid #000; padding-top: 1mm; }

        .son-letras { font-size: 8px; font-style: italic; margin-top: 1mm; }
        .qr-sunat { width: 55mm; height: 55mm; margin: 2mm auto; display: block; }
        .badge-estado { font-weight: bold; }
    </style>
</head>
<body>
    <div class="text-center mb-1">
        <p class="empresa-nombre">{{ $company->razon_social }}</p>
        <p class="empresa-dato">RUC: {{ $company->ruc }}</p>
        @if ($company->direccion)
            <p class="empresa-dato">{{ $company->direccion }}</p>
        @endif
        @if ($company->telefono)
            <p class="empresa-dato">Tel: {{ $company->telefono }}</p>
        @endif
    </div>

    <div class="separador"></div>

    <div class="text-center mb-1">
        <p class="titulo-doc">{{ $etiquetaDocumento }}</p>
        <p class="empresa-dato"><strong>{{ $venta->numero }}</strong></p>
        <p class="empresa-dato">{{ $venta->fecha->format('d/m/Y') }}</p>
    </div>

    <div class="separador"></div>

    <p class="empresa-dato mb-1">
        Cliente: {{ $venta->cliente->nombre }}<br>
        {{ $venta->cliente->tipo_documento }}: {{ $venta->cliente->documento }}
    </p>

    <div class="separador"></div>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 15%;">Cant.</th>
                <th style="width: 55%;">Descripción</th>
                <th style="width: 30%;" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->items as $item)
                <tr>
                    <td>{{ number_format($item->cantidad, 2) }}</td>
                    <td>{{ $item->producto->nombre ?? '-' }} <br>(S/ {{ number_format($item->precio_unitario, 2) }} c/u)</td>
                    <td class="text-end">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="separador"></div>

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
            <td>TOTAL</td>
            <td class="text-end">S/ {{ number_format($desglose['total'], 2) }}</td>
        </tr>
    </table>

    <p class="son-letras">{{ $sonLetras }}</p>

    @if ($esDocumentoSunat)
        <div class="separador"></div>
        <div class="text-center">
            @if ($qr ?? null)
                <img class="qr-sunat" src="{{ $qr }}" alt="QR SUNAT">
            @endif
            <p class="empresa-dato">Representación impresa de la {{ $venta->tipo_documento === 'FACTURA' ? 'Factura' : 'Boleta de Venta' }} Electrónica.</p>
            <p class="empresa-dato">Estado SUNAT: <span class="badge-estado">{{ $venta->estado_sunat }}</span></p>
        </div>
    @endif

    <div class="separador"></div>

    <p class="text-center empresa-dato">
        Atendido por {{ $venta->usuario->name ?? '-' }}<br>
        {{ now()->format('d/m/Y H:i') }}
    </p>
</body>
</html>
