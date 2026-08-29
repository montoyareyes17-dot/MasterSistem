@extends('layouts.app')

@section('page-title', 'Egresos')

@php
    $egresoEditando = old('_egreso_id') ? \App\Models\Egreso::find(old('_egreso_id')) : null;
    $nombresMeses = [
        '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
        '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto',
        '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre',
    ];
    $etiquetaMes = fn ($valor) => $nombresMeses[substr($valor, 5, 2)].' '.substr($valor, 0, 4);
@endphp

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Egresos registrados</h5>
                <div class="d-flex align-items-center gap-2">
                    <form method="GET" action="{{ route('egresos.index') }}">
                        <select name="mes" class="form-control form-select" onchange="this.form.submit()">
                            @foreach ($mesesConDatos as $valorMes)
                                <option value="{{ $valorMes }}" {{ $valorMes === $mes ? 'selected' : '' }}>{{ $etiquetaMes($valorMes) }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('egresos.create') }}"
                       hx-get="{{ route('egresos.create') }}"
                       hx-target="#modalEgresoContent" hx-select="#modalEgresoContent" hx-swap="outerHTML"
                       hx-push-url="false"
                       data-bs-toggle="modal" data-bs-target="#modalEgreso"
                       class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                        <i class="ri-add-line d-none d-sm-inline-block"></i>
                        <span>Nuevo egreso</span>
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="border rounded-3 p-3 h-100">
                        <span class="text-secondary fs-13 d-block mb-1">Total gastado en {{ $etiquetaMes($mes) }}</span>
                        <span class="fs-24 fw-bold">S/ {{ number_format($totalMes, 2) }}</span>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="border rounded-3 p-3 h-100">
                        <span class="text-secondary fs-13 d-block mb-2">Por categoría</span>
                        @forelse ($porCategoria as $categoria => $monto)
                            <div class="d-flex justify-content-between fs-13 mb-1">
                                <span>{{ config('egreso_categorias')[$categoria] ?? $categoria }}</span>
                                <strong>S/ {{ number_format($monto, 2) }}</strong>
                            </div>
                        @empty
                            <span class="text-secondary fs-13">Sin egresos este mes.</span>
                        @endforelse
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded-3 p-3 h-100">
                        <span class="text-secondary fs-13 d-block mb-2">Por método de pago</span>
                        @forelse ($porMetodoPago as $metodo => $monto)
                            <div class="d-flex justify-content-between fs-13 mb-1">
                                <span>{{ config('egreso_metodos_pago')[$metodo] ?? $metodo }}</span>
                                <strong>S/ {{ number_format($monto, 2) }}</strong>
                            </div>
                        @empty
                            <span class="text-secondary fs-13">Sin egresos este mes.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Beneficiario</th>
                            <th scope="col">Método de pago</th>
                            <th scope="col">Monto</th>
                            <th scope="col">Registrado por</th>
                            <th scope="col" style="width: 1%; white-space: nowrap;" class="text-center">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($egresos as $egreso)
                            <tr>
                                <td>{{ $egreso->fecha->format('d/m/Y') }}</td>
                                <td>{{ config('egreso_categorias')[$egreso->categoria] ?? $egreso->categoria }}</td>
                                <td>
                                    {{ $egreso->descripcion }}
                                    @if ($egreso->comprobante_path)
                                        <a href="{{ asset('storage/'.$egreso->comprobante_path) }}" target="_blank" rel="noopener" title="Ver comprobante">
                                            <i class="material-symbols-outlined fs-14 align-middle text-secondary">attach_file</i>
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $egreso->beneficiario ?? '-' }}</td>
                                <td>{{ config('egreso_metodos_pago')[$egreso->metodo_pago] ?? $egreso->metodo_pago }}</td>
                                <td>S/ {{ number_format($egreso->monto, 2) }}</td>
                                <td>{{ $egreso->usuario->name ?? '-' }}</td>
                                <td style="width: 1%; white-space: nowrap;">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <button type="button"
                                            hx-get="{{ route('egresos.edit', $egreso) }}"
                                            hx-target="#modalEgresoContent" hx-select="#modalEgresoContent" hx-swap="outerHTML"
                                            hx-push-url="false"
                                            data-bs-toggle="modal" data-bs-target="#modalEgreso"
                                            class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                            <i class="material-symbols-outlined fs-14">edit</i>
                                        </button>
                                        <form method="POST" action="{{ route('egresos.destroy', $egreso) }}" onsubmit="return confirm('¿Eliminar este egreso?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Eliminar">
                                                <i class="material-symbols-outlined fs-14">delete</i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">No hay egresos registrados en {{ $etiquetaMes($mes) }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEgreso" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            @if ($egresoEditando)
                @include('egresos._modal', ['egreso' => $egresoEditando])
            @else
                <div class="modal-content" id="modalEgresoContent"></div>
            @endif
        </div>
    </div>

    @if ($errors->any())
        <script>
            (function () {
                var modalEl = document.getElementById('modalEgreso');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
