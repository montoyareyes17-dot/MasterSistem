@extends('layouts.app')

@section('page-title', 'Empresas')

@section('content')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-lg-4">
                <h5 class="mb-0">Empresas registradas</h5>
                <a href="{{ route('admin.companies.create') }}" class="btn btn-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3">
                    <i class="ri-add-line d-none d-sm-inline-block"></i>
                    <span>Nueva empresa</span>
                </a>
            </div>

            <div class="default-table-area all-projects">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Razón social</th>
                                <th scope="col">RUC</th>
                                <th scope="col">Usuarios</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Registrada</th>
                                <th scope="col">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($companies as $company)
                                <tr>
                                    <td>{{ $company->razon_social }}</td>
                                    <td>{{ $company->ruc ?? '-' }}</td>
                                    <td>{{ $company->users_count }}</td>
                                    <td>
                                        @if ($company->activo)
                                            <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Activa</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Suspendida</span>
                                        @endif
                                    </td>
                                    <td>{{ $company->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.companies.edit', $company) }}" class="ps-0 border-0 bg-transparent lh-1 position-relative top-2">
                                            <i class="material-symbols-outlined fs-16 text-body">edit</i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">Aún no hay empresas registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $companies->links() }}
            </div>
        </div>
    </div>
@endsection
