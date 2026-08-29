@php
    $usuario = $usuario ?? null;
    $permisos = $permisos ?? config('module_permissions');
    $esAdmin = old('es_admin', $usuario?->hasRole('admin') ?? false);
    $permisosAsignados = old('permisos', $usuario?->getPermissionNames()->toArray() ?? []);
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Nombre completo *</label>
        <input type="text" name="name" value="{{ old('name', $usuario?->name) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Usuario (para iniciar sesión) *</label>
        <input type="text" name="username" value="{{ old('username', $usuario?->username) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Email (opcional)</label>
        <input type="email" name="email" value="{{ old('email', $usuario?->email) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="label text-secondary">Contraseña {{ $usuario ? '(dejar en blanco para no cambiarla)' : '*' }}</label>
        <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres">
    </div>

    @if ($usuario)
        <div class="col-md-12 mb-3">
            <div class="form-check">
                <input type="checkbox" name="activo" value="1" class="form-check-input" id="activo" {{ old('activo', $usuario->activo) ? 'checked' : '' }}>
                <label class="form-check-label" for="activo">Usuario activo (desmarcar para bloquear su acceso)</label>
            </div>
        </div>
    @endif

    <div class="col-md-12 mb-3">
        <div class="form-check">
            <input type="checkbox" name="es_admin" value="1" class="form-check-input" id="es_admin" {{ $esAdmin ? 'checked' : '' }} onchange="document.getElementById('permisos-box').classList.toggle('d-none', this.checked)">
            <label class="form-check-label" for="es_admin">Administrador (acceso total a todo)</label>
        </div>
    </div>

    <div class="col-md-12 mb-3 {{ $esAdmin ? 'd-none' : '' }}" id="permisos-box">
        <label class="label text-secondary mb-2">Permisos (a qué módulos puede entrar este usuario)</label>
        <div class="row">
            @foreach ($permisos as $clave => $etiqueta)
                <div class="col-md-4 mb-2">
                    <div class="form-check">
                        <input type="checkbox" name="permisos[]" value="{{ $clave }}" class="form-check-input" id="permiso-{{ $clave }}" {{ in_array($clave, $permisosAsignados, true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="permiso-{{ $clave }}">{{ $etiqueta }}</label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
