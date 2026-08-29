@extends('layouts.app')

@section('page-title', 'Clientes')

@php
    $clienteEditando = old('_cliente_id') ? \App\Models\Cliente::find(old('_cliente_id')) : null;
@endphp

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Listado de clientes</h5>
                <a href="{{ route('clientes.create') }}"
                   hx-get="{{ route('clientes.create') }}"
                   hx-target="#modalClienteContent" hx-select="#modalClienteContent" hx-swap="outerHTML"
                   hx-push-url="false"
                   data-bs-toggle="modal" data-bs-target="#modalCliente"
                   class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nuevo cliente</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Documento</th>
                            <th scope="col">Nombre / Razón social</th>
                            <th scope="col">Contacto</th>
                            <th scope="col">WhatsApp</th>
                            <th scope="col">Cobranza</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clientes as $cliente)
                            <tr>
                                <td>{{ $cliente->tipo_documento }} {{ $cliente->documento }}</td>
                                <td>{{ $cliente->nombre }}</td>
                                <td>{{ $cliente->contacto ?? '-' }}</td>
                                <td>{{ $cliente->whatsapp ?? '-' }}</td>
                                <td>
                                    @if ($cliente->tipo_cobranza === 'CREDITO')
                                        Crédito ({{ $cliente->dias_credito }}d, S/ {{ number_format($cliente->linea_credito, 2) }})
                                    @else
                                        Contado
                                    @endif
                                </td>
                                <td>
                                    @if ($cliente->activo)
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Activo</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button"
                                            hx-get="{{ route('clientes.edit', $cliente) }}"
                                            hx-target="#modalClienteContent" hx-select="#modalClienteContent" hx-swap="outerHTML"
                                            hx-push-url="false"
                                            data-bs-toggle="modal" data-bs-target="#modalCliente"
                                            class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                            <i class="material-symbols-outlined fs-14">edit</i>
                                        </button>
                                        @if ($cliente->activo)
                                            <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" onsubmit="return confirm('¿Desactivar este cliente? Podrás reactivarlo luego editándolo.');">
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

    <div class="modal fade" id="modalCliente" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            @include('clientes._modal', ['cliente' => $clienteEditando])
        </div>
    </div>

    @if ($errors->any())
        <script>
            (function () {
                var modalEl = document.getElementById('modalCliente');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
