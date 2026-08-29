@extends('layouts.app')

@section('page-title', 'Registro de Ventas')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Ventas registradas</h5>
                <a href="{{ route('ventas.create') }}" class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nueva venta</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Documento</th>
                            <th scope="col">Cliente</th>
                            <th scope="col">Almacén</th>
                            <th scope="col">Total</th>
                            <th scope="col">Estado SUNAT</th>
                            <th scope="col">Registrado por</th>
                            <th scope="col">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $badgesSunat = [
                                'ACEPTADO' => 'success',
                                'RECHAZADO' => 'danger',
                                'ERROR' => 'danger',
                                'PENDIENTE' => 'secondary',
                                'NO_APLICA' => 'secondary',
                            ];
                        @endphp
                        @foreach ($ventas as $venta)
                            <tr>
                                <td>{{ $venta->fecha->format('d/m/Y') }}</td>
                                <td>{{ $venta->tipo_documento }} {{ $venta->numero }}</td>
                                <td>{{ $venta->cliente->nombre }}</td>
                                <td>{{ $venta->almacen->nombre }}</td>
                                <td>S/ {{ number_format($venta->total, 2) }}</td>
                                <td>
                                    @php $colorSunat = $badgesSunat[$venta->estado_sunat] ?? 'secondary'; @endphp
                                    <span class="badge bg-{{ $colorSunat }} bg-opacity-10 text-{{ $colorSunat }} p-2 fs-12 fw-normal">{{ $venta->estado_sunat }}</span>
                                </td>
                                <td>{{ $venta->usuario->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('ventas.show', $venta) }}" class="text-primary" title="Ver">
                                            <i class="material-symbols-outlined fs-16">visibility</i>
                                        </a>
                                        <a href="{{ route('ventas.pdf', $venta) }}" target="_blank" class="text-secondary" title="PDF">
                                            <i class="material-symbols-outlined fs-16">picture_as_pdf</i>
                                        </a>
                                        @if (in_array($venta->estado_sunat, ['RECHAZADO', 'ERROR']))
                                            <form method="POST" action="{{ route('ventas.reenviar', $venta) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-link p-0 text-warning" title="Reintentar envío">
                                                    <i class="material-symbols-outlined fs-16">refresh</i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
