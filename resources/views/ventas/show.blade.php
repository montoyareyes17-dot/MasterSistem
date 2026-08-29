@extends('layouts.app')

@section('page-title', 'Venta '.$venta->numero)

@section('content')
    @php
        $badges = [
            'ACEPTADO' => 'success',
            'RECHAZADO' => 'danger',
            'ERROR' => 'danger',
            'PENDIENTE' => 'secondary',
            'NO_APLICA' => 'secondary',
        ];
        $color = $badges[$venta->estado_sunat] ?? 'secondary';
    @endphp

    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="mb-1">{{ $venta->tipo_documento }} {{ $venta->numero }}</h5>
                    <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} p-2 fs-12 fw-normal">{{ $venta->estado_sunat }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('ventas.pdf', $venta) }}" target="_blank" class="btn btn-outline-secondary btn-sm">Ver PDF</a>
                    @if (in_array($venta->estado_sunat, ['RECHAZADO', 'ERROR']))
                        <form method="POST" action="{{ route('ventas.reenviar', $venta) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-warning btn-sm">Reintentar envío</button>
                        </form>
                    @endif
                </div>
            </div>

            @if (in_array($venta->estado_sunat, ['RECHAZADO', 'ERROR']) && $venta->sunat_descripcion_respuesta)
                <div class="alert alert-danger">
                    <strong>SUNAT:</strong> {{ $venta->sunat_descripcion_respuesta }}
                    @if ($venta->sunat_codigo_respuesta)
                        (código {{ $venta->sunat_codigo_respuesta }})
                    @endif
                </div>
            @endif

            @if ($venta->estado_sunat === 'ACEPTADO')
                <div class="alert alert-success">
                    Comprobante aceptado por SUNAT.
                    @if ($venta->hash_cdr)
                        Hash: {{ $venta->hash_cdr }}
                    @endif
                </div>
            @endif

            <div class="row mb-4">
                <div class="col-md-4">
                    <span class="text-secondary d-block">Cliente</span>
                    <strong>{{ $venta->cliente->nombre }}</strong>
                </div>
                <div class="col-md-4">
                    <span class="text-secondary d-block">Fecha</span>
                    <strong>{{ $venta->fecha->format('d/m/Y') }}</strong>
                </div>
                <div class="col-md-4">
                    <span class="text-secondary d-block">Almacén</span>
                    <strong>{{ $venta->almacen->nombre }}</strong>
                </div>
            </div>

            <div class="table-responsive mb-3">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Producto</th>
                            <th scope="col">Cantidad</th>
                            <th scope="col">Precio unitario</th>
                            <th scope="col">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($venta->items as $item)
                            <tr>
                                <td>{{ $item->producto->sku }} - {{ $item->producto->nombre }}</td>
                                <td>{{ $item->cantidad }}</td>
                                <td>S/ {{ number_format($item->precio_unitario, 2) }}</td>
                                <td>S/ {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end">
                <p class="mb-1">Subtotal: S/ {{ number_format($venta->subtotal, 2) }}</p>
                <p class="mb-1">IGV: S/ {{ number_format($venta->igv, 2) }}</p>
                <h5>Total: S/ {{ number_format($venta->total, 2) }}</h5>
            </div>

            @if ($venta->observaciones)
                <p class="text-secondary mt-3 mb-0">Observaciones: {{ $venta->observaciones }}</p>
            @endif
        </div>
    </div>
@endsection
