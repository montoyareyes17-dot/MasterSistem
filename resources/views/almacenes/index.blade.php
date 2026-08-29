@extends('layouts.app')

@section('page-title', 'Almacenes')

@php
    $almacenEditando = old('_almacen_id') ? \App\Models\Almacen::find(old('_almacen_id')) : null;
@endphp

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Listado de almacenes</h5>
                <a href="{{ route('almacenes.create') }}"
                   hx-get="{{ route('almacenes.create') }}"
                   hx-target="#modalAlmacenContent" hx-select="#modalAlmacenContent" hx-swap="outerHTML"
                   hx-push-url="false"
                   data-bs-toggle="modal" data-bs-target="#modalAlmacen"
                   class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nuevo almacén</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Nombre</th>
                            <th scope="col">Dirección</th>
                            <th scope="col">Principal</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($almacenes as $almacen)
                            <tr>
                                <td>{{ $almacen->nombre }}</td>
                                <td>{{ $almacen->direccion ?? '-' }}</td>
                                <td>
                                    @if ($almacen->es_principal)
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Principal</span>
                                    @else
                                        <span class="text-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($almacen->activo)
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Activo</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button"
                                            hx-get="{{ route('almacenes.edit', $almacen) }}"
                                            hx-target="#modalAlmacenContent" hx-select="#modalAlmacenContent" hx-swap="outerHTML"
                                            hx-push-url="false"
                                            data-bs-toggle="modal" data-bs-target="#modalAlmacen"
                                            class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                            <i class="material-symbols-outlined fs-14">edit</i>
                                        </button>
                                        @if ($almacen->activo)
                                            <form method="POST" action="{{ route('almacenes.destroy', $almacen) }}" onsubmit="return confirm('¿Desactivar este almacén? Podrás reactivarlo luego editándolo.');">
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

    <div class="modal fade" id="modalAlmacen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            @include('almacenes._modal', ['almacen' => $almacenEditando])
        </div>
    </div>

    @if ($errors->any())
        <script>
            (function () {
                var modalEl = document.getElementById('modalAlmacen');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
