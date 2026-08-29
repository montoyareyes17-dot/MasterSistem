@extends('layouts.app')

@section('page-title', 'Cotización #'.$cotizacion->id)

@section('content')
    @php
        $badges = [
            'BORRADOR' => 'secondary',
            'ENVIADA' => 'info',
            'APROBADA' => 'primary',
            'RECHAZADA' => 'danger',
            'CONVERTIDA' => 'success',
        ];
        $color = $badges[$cotizacion->estado] ?? 'secondary';
    @endphp

    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="mb-1">Cotización #{{ $cotizacion->id }}</h5>
                    <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} p-2 fs-12 fw-normal">{{ $cotizacion->estado }}</span>
                </div>
                <div class="d-flex gap-2">
                    @if ($cotizacion->estado === 'BORRADOR')
                        <form method="POST" action="{{ route('cotizaciones.enviar', $cotizacion) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-primary btn-sm">Marcar como enviada</button>
                        </form>
                    @endif
                    @if (in_array($cotizacion->estado, ['BORRADOR', 'ENVIADA']))
                        <form method="POST" action="{{ route('cotizaciones.aprobar', $cotizacion) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-primary btn-sm">Aprobar</button>
                        </form>
                        <form method="POST" action="{{ route('cotizaciones.rechazar', $cotizacion) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Rechazar</button>
                        </form>
                    @endif
                    @if ($cotizacion->estado === 'APROBADA')
                        <a href="{{ route('ventas.create', ['cotizacion_id' => $cotizacion->id]) }}" class="btn btn-primary btn-sm">
                            Convertir a venta
                        </a>
                    @endif
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <span class="text-secondary d-block">Cliente</span>
                    <strong>{{ $cotizacion->cliente->nombre }}</strong>
                </div>
                <div class="col-md-4">
                    <span class="text-secondary d-block">Fecha</span>
                    <strong>{{ $cotizacion->fecha->format('d/m/Y') }}</strong>
                </div>
                <div class="col-md-4">
                    <span class="text-secondary d-block">Vigencia</span>
                    <strong>{{ $cotizacion->fecha_vencimiento?->format('d/m/Y') ?? '-' }}</strong>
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
                        @foreach ($cotizacion->items as $item)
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
                <p class="mb-1">Subtotal: S/ {{ number_format($cotizacion->subtotal, 2) }}</p>
                <p class="mb-1">IGV: S/ {{ number_format($cotizacion->igv, 2) }}</p>
                <h5>Total: S/ {{ number_format($cotizacion->total, 2) }}</h5>
            </div>

            @if ($cotizacion->observaciones)
                <p class="text-secondary mt-3 mb-0">Observaciones: {{ $cotizacion->observaciones }}</p>
            @endif
        </div>
    </div>
@endsection
