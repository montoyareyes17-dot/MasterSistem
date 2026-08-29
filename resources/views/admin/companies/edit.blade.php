@extends('layouts.app')

@section('page-title', 'Editar empresa')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.companies.update', $company) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="label text-secondary">Razón social *</label>
                        <input type="text" name="razon_social" value="{{ old('razon_social', $company->razon_social) }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">RUC *</label>
                        <input type="text" name="ruc" value="{{ old('ruc', $company->ruc) }}" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="activo" value="1" class="form-check-input" id="activo" {{ old('activo', $company->activo) ? 'checked' : '' }}>
                            <label class="form-check-label" for="activo">Empresa activa (desmarcar para suspender el acceso)</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary py-2 px-4 fw-medium rounded-3">Guardar</button>
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary py-2 px-4 fw-medium rounded-3">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <h6 class="mb-3">Usuarios de esta empresa</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Nombre</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Email</th>
                            <th scope="col">Acceso</th>
                            <th scope="col" style="width: 1%; white-space: nowrap;" class="text-center">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($company->users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->hasRole('admin'))
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Administrador (acceso total)</span>
                                    @else
                                        {{ $user->getPermissionNames()->map(fn ($p) => config('module_permissions')[$p] ?? $p)->join(', ') ?: 'Sin permisos asignados' }}
                                    @endif
                                </td>
                                <td style="width: 1%; white-space: nowrap;" class="text-center">
                                    <button type="button"
                                        class="btn btn-warning btn-sm text-white rounded-3 d-inline-flex align-items-center justify-content-center"
                                        title="Cambiar contraseña"
                                        data-bs-toggle="modal" data-bs-target="#modalPassword{{ $user->id }}">
                                        <i class="material-symbols-outlined fs-14">key</i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Sin usuarios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach ($company->users as $user)
        <div class="modal fade" id="modalPassword{{ $user->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.companies.users.password', [$company, $user]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Cambiar contraseña de {{ $user->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="label text-secondary">Nueva contraseña *</label>
                                <input type="password" name="password" class="form-control" minlength="8" required>
                            </div>
                            <div class="mb-3">
                                <label class="label text-secondary">Confirmar contraseña *</label>
                                <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
