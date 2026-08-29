@extends('layouts.app')

@section('page-title', 'Nueva empresa')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.companies.store') }}">
                @csrf
                <h6 class="mb-3">Datos de la empresa</h6>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="label text-secondary">Razón social *</label>
                        <input type="text" name="razon_social" value="{{ old('razon_social') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="label text-secondary">RUC *</label>
                        <input type="text" name="ruc" value="{{ old('ruc') }}" class="form-control">
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="mb-3">Usuario administrador inicial</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Nombre completo *</label>
                        <input type="text" name="admin_name" value="{{ old('admin_name') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Usuario (para iniciar sesión) *</label>
                        <input type="text" name="admin_username" value="{{ old('admin_username') }}" class="form-control" placeholder="admin.empresa">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Email *</label>
                        <input type="email" name="admin_email" value="{{ old('admin_email') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="label text-secondary">Contraseña *</label>
                        <input type="password" name="admin_password" class="form-control" placeholder="Mínimo 8 caracteres">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary py-2 px-4 fw-medium rounded-3">Crear empresa</button>
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary py-2 px-4 fw-medium rounded-3">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
