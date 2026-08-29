@extends('layouts.app')

@section('page-title', 'Usuarios')

@php
    $usuarioEditando = old('_usuario_id') ? \App\Models\User::find(old('_usuario_id')) : null;
@endphp

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Usuarios de tu empresa</h5>
                <a href="{{ route('usuarios.create') }}"
                   hx-get="{{ route('usuarios.create') }}"
                   hx-target="#modalUsuarioContent" hx-select="#modalUsuarioContent" hx-swap="outerHTML"
                   hx-push-url="false"
                   data-bs-toggle="modal" data-bs-target="#modalUsuario"
                   class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nuevo usuario</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Nombre</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Acceso</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->name }}</td>
                                <td>{{ $usuario->username }}</td>
                                <td>
                                    @if ($usuario->hasRole('admin'))
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Administrador</span>
                                    @else
                                        {{ $usuario->getPermissionNames()->map(fn ($p) => config('module_permissions')[$p] ?? $p)->join(', ') ?: 'Sin permisos' }}
                                    @endif
                                </td>
                                <td>
                                    @if ($usuario->activo)
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Activo</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button"
                                            hx-get="{{ route('usuarios.edit', $usuario) }}"
                                            hx-target="#modalUsuarioContent" hx-select="#modalUsuarioContent" hx-swap="outerHTML"
                                            hx-push-url="false"
                                            data-bs-toggle="modal" data-bs-target="#modalUsuario"
                                            class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Editar">
                                            <i class="material-symbols-outlined fs-14">edit</i>
                                        </button>
                                        @if ($usuario->id !== auth()->id())
                                            <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" onsubmit="return confirm('¿Eliminar este usuario?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center" title="Eliminar">
                                                    <i class="material-symbols-outlined fs-14">delete</i>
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

    <div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            @include('usuarios._modal', ['usuario' => $usuarioEditando])
        </div>
    </div>

    @if ($errors->any())
        <script>
            (function () {
                var modalEl = document.getElementById('modalUsuario');
                if (modalEl) { new bootstrap.Modal(modalEl).show(); }
            })();
        </script>
    @endif
@endsection
