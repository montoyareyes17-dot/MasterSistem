@extends('layouts.app')

@section('page-title', 'Registro de Compras')

@php
    $compraEditando = old('_compra_id') ? \App\Models\Compra::find(old('_compra_id')) : null;
@endphp

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Compras registradas</h5>
                <a href="{{ route('compras.create') }}" class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nueva compra</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Proveedor</th>
                            <th scope="col">Documento</th>
                            <th scope="col">Almacén</th>
                            <th scope="col">Total</th>
                            <th scope="col">Registrado por</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($compras as $compra)
                            <tr>
                                <td>{{ $compra->fecha->format('d/m/Y') }}</td>
                                <td>{{ $compra->proveedor->razon_social }}</td>
                                <td>{{ $compra->tipo_documento_proveedor }} {{ $compra->numero_documento }}</td>
                                <td>{{ $compra->almacen->nombre }}</td>
                                <td>S/ {{ number_format($compra->total, 2) }}</td>
                                <td>{{ $compra->usuario->name ?? '-' }}</td>
                                <td>
                                    @if ($compra->anulada)
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Anulada</span>
                                    @else
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Activa</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('compras.pdf', $compra) }}" target="_blank" rel="noopener"
                                            class="btn btn-info btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="PDF">
                                            <i class="material-symbols-outlined fs-14">picture_as_pdf</i>
                                        </a>
                                        @unless ($compra->anulada)
                                            <button type="button"
                                                hx-get="{{ route('compras.edit', $compra) }}"
                                                hx-target="#modalCompraContent" hx-select="#modalCompraContent" hx-swap="outerHTML"
                                                hx-push-url="false"
                                                data-bs-toggle="modal" data-bs-target="#modalCompra"
                                                class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                                <i class="material-symbols-outlined fs-14">edit</i>
                                            </button>
                                            <form method="POST" action="{{ route('compras.destroy', $compra) }}" onsubmit="return confirm('¿Anular esta compra? Se revertirá el stock que había ingresado. Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Eliminar">
                                                    <i class="material-symbols-outlined fs-14">block</i>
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

    <div class="modal fade" id="modalCompra" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            @if ($compraEditando)
                @include('compras._modal', ['compra' => $compraEditando])
            @else
                <div class="modal-content" id="modalCompraContent"></div>
            @endif
        </div>
    </div>

    @if ($errors->any() && $compraEditando)
        <script>
            (function () {
                var modalEl = document.getElementById('modalCompra');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
