@extends('layouts.app')

@section('page-title', 'Cotizaciones')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Cotizaciones</h5>
                <a href="{{ route('cotizaciones.create') }}" class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nueva cotización</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Fecha Vencimiento</th>
                            <th scope="col">Cliente</th>
                            <th scope="col">Cel</th>
                            <th scope="col">SubTotal</th>
                            <th scope="col">IGV</th>
                            <th scope="col">Total</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Vendedor</th>
                            <th scope="col" style="width: 1%; white-space: nowrap;" class="text-center">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cotizaciones as $cotizacion)
                            <tr>
                                <td>{{ $cotizacion->fecha->format('d/m/Y') }}</td>
                                <td>{{ $cotizacion->fecha_vencimiento?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $cotizacion->cliente->nombre }}</td>
                                <td>{{ $cotizacion->cliente->telefono ?? '-' }}</td>
                                <td>S/ {{ number_format($cotizacion->subtotal, 2) }}</td>
                                <td>S/ {{ number_format($cotizacion->igv, 2) }}</td>
                                <td>S/ {{ number_format($cotizacion->total, 2) }}</td>
                                <td>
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
                                    <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} p-2 fs-12 fw-normal">{{ $cotizacion->estado }}</span>
                                </td>
                                <td>{{ $cotizacion->usuario->name ?? '-' }}</td>
                                <td style="width: 1%; white-space: nowrap;">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('cotizaciones.show', $cotizacion) }}"
                                            class="btn btn-info btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Ver">
                                            <i class="material-symbols-outlined fs-14">visibility</i>
                                        </a>
                                        <a href="{{ route('cotizaciones.pdf', $cotizacion) }}" target="_blank" rel="noopener"
                                            class="btn btn-primary btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="PDF">
                                            <i class="material-symbols-outlined fs-14">picture_as_pdf</i>
                                        </a>
                                        @if ($cotizacion->estado === 'BORRADOR')
                                            <a href="{{ route('cotizaciones.edit', $cotizacion) }}"
                                                class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                                <i class="material-symbols-outlined fs-14">edit</i>
                                            </a>
                                        @endif
                                        @unless ($cotizacion->estado === 'CONVERTIDA')
                                            <form method="POST" action="{{ route('cotizaciones.destroy', $cotizacion) }}" onsubmit="return confirm('¿Eliminar esta cotización? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Eliminar">
                                                    <i class="material-symbols-outlined fs-14">delete</i>
                                                </button>
                                            </form>
                                        @endunless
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
