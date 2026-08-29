@extends('layouts.app')

@section('page-title', 'Productos')

@php
    $productoEditando = old('_producto_id') ? \App\Models\Producto::find(old('_producto_id')) : null;
@endphp

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Listado de productos</h5>
                <a href="{{ route('productos.create') }}"
                   hx-get="{{ route('productos.create') }}"
                   hx-target="#modalProductoContent" hx-select="#modalProductoContent" hx-swap="outerHTML"
                   hx-push-url="false"
                   data-bs-toggle="modal" data-bs-target="#modalProducto"
                   class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nuevo producto</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Unidad</th>
                            <th scope="col">Precio venta</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($productos as $producto)
                            <tr>
                                <td>{{ $producto->sku ?? '-' }}</td>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->categoria ?? '-' }}</td>
                                <td>{{ $producto->unidad_medida }}</td>
                                <td>{{ number_format($producto->precio_venta, 2) }}</td>
                                <td>
                                    {{ $producto->stock_actual }}
                                    @if ($producto->stock_actual <= $producto->stock_minimo)
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-1 fs-11 fw-normal ms-1">Stock bajo</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($producto->activo)
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Activo</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button"
                                            hx-get="{{ route('productos.kardex', $producto) }}"
                                            hx-target="#modalKardexContent" hx-select="#modalKardexContent" hx-swap="outerHTML"
                                            hx-push-url="false"
                                            data-bs-toggle="modal" data-bs-target="#modalKardex"
                                            class="btn btn-secondary btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Kardex">
                                            <i class="material-symbols-outlined fs-14">history</i>
                                        </button>
                                        <button type="button"
                                            hx-get="{{ route('productos.edit', $producto) }}"
                                            hx-target="#modalProductoContent" hx-select="#modalProductoContent" hx-swap="outerHTML"
                                            hx-push-url="false"
                                            data-bs-toggle="modal" data-bs-target="#modalProducto"
                                            class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                            <i class="material-symbols-outlined fs-14">edit</i>
                                        </button>
                                        @if ($producto->activo)
                                            <form method="POST" action="{{ route('productos.destroy', $producto) }}" onsubmit="return confirm('¿Desactivar este producto? Podrás reactivarlo luego editándolo.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Desactivar">
                                                    <i class="material-symbols-outlined fs-14">block</i>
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

    <div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            @include('productos._modal', ['producto' => $productoEditando])
        </div>
    </div>

    <div class="modal fade" id="modalKardex" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalKardexContent"></div>
        </div>
    </div>

    @if ($errors->any())
        <script>
            (function () {
                var modalEl = document.getElementById('modalProducto');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
