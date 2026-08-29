<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Compra #{{ $compra->id }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .anulada { color: #c0392b; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-end { text-align: right; }
        .datos { width: 100%; margin-top: 10px; }
        .datos td { border: none; padding: 2px 0; }
        .totales { width: 300px; margin-left: auto; margin-top: 12px; }
        .totales td { border: none; padding: 2px 0; }
    </style>
</head>
<body>
    <h1>Comprobante de Compra #{{ $compra->id }}</h1>
    @if ($compra->anulada)
        <p class="anulada">ANULADA{{ $compra->anulada_at ? ' el '.$compra->anulada_at->format('d/m/Y H:i') : '' }}{{ $compra->motivo_anulacion ? ' — '.$compra->motivo_anulacion : '' }}</p>
    @endif

    <table class="datos">
        <tr>
            <td><strong>Proveedor:</strong> {{ $compra->proveedor->razon_social }} ({{ $compra->proveedor->documento }})</td>
            <td><strong>Fecha:</strong> {{ $compra->fecha->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Documento:</strong> {{ $compra->tipo_documento_proveedor }} {{ $compra->numero_documento }}</td>
            <td><strong>Almacén:</strong> {{ $compra->almacen->nombre }}</td>
        </tr>
        <tr>
            <td><strong>Registrado por:</strong> {{ $compra->usuario->name ?? '-' }}</td>
            <td><strong>Observaciones:</strong> {{ $compra->observaciones ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Producto</th>
                <th class="text-end">Cantidad</th>
                <th class="text-end">Costo unitario</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($compra->items as $item)
                <tr>
                    <td>{{ $item->producto->sku ?? '-' }}</td>
                    <td>{{ $item->producto->nombre ?? '-' }}</td>
                    <td class="text-end">{{ number_format($item->cantidad, 2) }}</td>
                    <td class="text-end">S/ {{ number_format($item->costo_unitario, 2) }}</td>
                    <td class="text-end">S/ {{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td>Subtotal</td>
            <td class="text-end">S/ {{ number_format($compra->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>IGV</td>
            <td class="text-end">S/ {{ number_format($compra->igv, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td class="text-end"><strong>S/ {{ number_format($compra->total, 2) }}</strong></td>
        </tr>
    </table>
</body>
</html>
