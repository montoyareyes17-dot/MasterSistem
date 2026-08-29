@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <h4 class="mb-2">Hola, {{ auth()->user()->name }} 👋</h4>
            <p class="text-secondary mb-0">
                Bienvenido al panel de {{ auth()->user()->company->razon_social }}.
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-white border-0 rounded-3 h-100">
                <div class="card-body p-4">
                    <h6 class="text-secondary mb-2">Productos</h6>
                    <h3 class="mb-3">{{ $totalProductos }}</h3>
                    <a href="{{ route('productos.index') }}" class="fw-medium text-primary text-decoration-none">Ver productos</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-white border-0 rounded-3 h-100">
                <div class="card-body p-4">
                    <h6 class="text-secondary mb-2">Clientes</h6>
                    <h3 class="mb-3">{{ $totalClientes }}</h3>
                    <a href="{{ route('clientes.index') }}" class="fw-medium text-primary text-decoration-none">Ver clientes</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-white border-0 rounded-3 h-100">
                <div class="card-body p-4">
                    <h6 class="text-secondary mb-2">Almacenes</h6>
                    <h3 class="mb-3">{{ $totalAlmacenes }}</h3>
                    <a href="{{ route('almacenes.index') }}" class="fw-medium text-primary text-decoration-none">Ver almacenes</a>
                </div>
            </div>
        </div>
    </div>
@endsection
