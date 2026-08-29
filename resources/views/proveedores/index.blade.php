@extends('layouts.app')

@section('page-title', 'Proveedores')

@php
    $proveedorEditando = old('_proveedor_id') ? \App\Models\Proveedor::find(old('_proveedor_id')) : null;
@endphp

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Listado de proveedores</h5>
                <a href="{{ route('proveedores.create') }}"
                   hx-get="{{ route('proveedores.create') }}"
                   hx-target="#modalProveedorContent" hx-select="#modalProveedorContent" hx-swap="outerHTML"
                   hx-push-url="false"
                   data-bs-toggle="modal" data-bs-target="#modalProveedor"
                   class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nuevo proveedor</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Documento</th>
                            <th scope="col">Razón social</th>
                            <th scope="col">Contacto</th>
                            <th scope="col">Teléfono</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proveedores as $proveedor)
                            <tr>
                                <td>{{ $proveedor->tipo_documento }} {{ $proveedor->documento }}</td>
                                <td>{{ $proveedor->razon_social }}</td>
                                <td>{{ $proveedor->contacto ?? '-' }}</td>
                                <td>{{ $proveedor->telefono ?? '-' }}</td>
                                <td>
                                    @if ($proveedor->activo)
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Activo</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button"
                                            hx-get="{{ route('proveedores.edit', $proveedor) }}"
                                            hx-target="#modalProveedorContent" hx-select="#modalProveedorContent" hx-swap="outerHTML"
                                            hx-push-url="false"
                                            data-bs-toggle="modal" data-bs-target="#modalProveedor"
                                            class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                            <i class="material-symbols-outlined fs-14">edit</i>
                                        </button>
                                        @if ($proveedor->activo)
                                            <form method="POST" action="{{ route('proveedores.destroy', $proveedor) }}" onsubmit="return confirm('¿Desactivar este proveedor?');">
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

    <div class="modal fade" id="modalProveedor" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            @include('proveedores._modal', ['proveedor' => $proveedorEditando])
        </div>
    </div>

    @if ($errors->any())
        <script>
            (function () {
                var modalEl = document.getElementById('modalProveedor');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
