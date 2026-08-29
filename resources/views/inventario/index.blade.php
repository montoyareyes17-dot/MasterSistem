@extends('layouts.app')

@section('page-title', 'Inventario')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Movimientos de stock</h5>
                <a href="{{ route('inventario.create') }}"
                   hx-get="{{ route('inventario.create') }}"
                   hx-target="#modalMovimientoContent" hx-select="#modalMovimientoContent" hx-swap="outerHTML"
                   hx-push-url="false"
                   data-bs-toggle="modal" data-bs-target="#modalMovimiento"
                   class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nuevo movimiento</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Almacén</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Origen</th>
                            <th scope="col">Cantidad</th>
                            <th scope="col">Stock resultante</th>
                            <th scope="col">Motivo</th>
                            <th scope="col">Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movimientos as $movimiento)
                            <tr>
                                <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $movimiento->producto->sku }} - {{ $movimiento->producto->nombre }}</td>
                                <td>{{ $movimiento->almacen->nombre }}</td>
                                <td>
                                    @if ($movimiento->tipo === 'ingreso')
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Ingreso</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Salida</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary p-2 fs-12 fw-normal text-capitalize">{{ $movimiento->origen }}</span>
                                </td>
                                <td class="{{ $movimiento->cantidad < 0 ? 'text-danger' : 'text-primary' }}">
                                    {{ $movimiento->cantidad > 0 ? '+' : '' }}{{ $movimiento->cantidad }}
                                </td>
                                <td>{{ $movimiento->stock_resultante }}</td>
                                <td>{{ $movimiento->motivo ?? '-' }}</td>
                                <td>{{ $movimiento->usuario->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalMovimiento" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            @include('inventario._modal', ['almacenes' => $almacenes])
        </div>
    </div>

    @if ($errors->any())
        <script>
            (function () {
                var modalEl = document.getElementById('modalMovimiento');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
