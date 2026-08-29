<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Ingresar - {{ config('app.name') }}</title>
        <!-- Styles -->
        @include('partials.styles')
    </head>
    <body class="boxed-size bg-white">
        @include('partials.preloader')

        <div class="container-fluid p-0">
            <div class="row g-0 min-vh-100">
                <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1d3557 100%);">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-5">
                            <span class="material-symbols-outlined fs-28">receipt_long</span>
                            <span class="fs-22 fw-bold">{{ config('app.name') }}</span>
                        </div>
                        <h2 class="fw-bold mb-3" style="max-width: 480px;">La forma más simple de cotizar, vender y controlar tu stock.</h2>
                        <p class="fs-16 text-white-50" style="max-width: 440px;">
                            Reemplaza tus hojas de Excel: administra tu inventario, genera cotizaciones profesionales y convierte tus ventas en un solo lugar.
                        </p>
                    </div>

                    <div class="d-flex flex-column gap-4 mt-5">
                        <div class="d-flex align-items-start gap-3">
                            <span class="material-symbols-outlined bg-white bg-opacity-10 rounded-3 p-2 fs-20">inventory_2</span>
                            <div>
                                <h6 class="text-white mb-1">Control de inventario</h6>
                                <p class="text-white-50 fs-14 mb-0">Stock actualizado automáticamente con cada venta.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="material-symbols-outlined bg-white bg-opacity-10 rounded-3 p-2 fs-20">request_quote</span>
                            <div>
                                <h6 class="text-white mb-1">Cotizaciones profesionales</h6>
                                <p class="text-white-50 fs-14 mb-0">Con tu logo y colores, listas para enviar en PDF.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="material-symbols-outlined bg-white bg-opacity-10 rounded-3 p-2 fs-20">point_of_sale</span>
                            <div>
                                <h6 class="text-white mb-1">Seguimiento de ventas</h6>
                                <p class="text-white-50 fs-14 mb-0">Desde la cotización hasta la nota de venta.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5">
                    <div class="w-100" style="max-width: 400px;">
                        <div class="d-lg-none d-flex align-items-center gap-2 mb-4">
                            <span class="material-symbols-outlined text-primary fs-28">receipt_long</span>
                            <span class="fs-22 fw-bold">{{ config('app.name') }}</span>
                        </div>

                        <h3 class="fs-26 mb-2">Ingresa a tu cuenta</h3>
                        <p class="fw-medium fs-16 text-secondary mb-4">Usa el RUC de tu empresa y tu usuario</p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="label text-secondary">RUC de tu empresa</label>
                                <input type="text" name="ruc" value="{{ old('ruc') }}" class="form-control h-55" placeholder="20123456789" autofocus>
                            </div>
                            <div class="form-group mb-4">
                                <label class="label text-secondary">Usuario</label>
                                <input type="text" name="username" value="{{ old('username') }}" class="form-control h-55" placeholder="tu.usuario">
                            </div>
                            <div class="form-group mb-4">
                                <label class="label text-secondary">Contraseña</label>
                                <input type="password" name="password" class="form-control h-55" placeholder="Escribe tu contraseña">
                            </div>
                            <div class="form-group mb-0">
                                <button type="submit" class="btn btn-primary fw-medium py-2 px-3 w-100">
                                    <div class="d-flex align-items-center justify-content-center py-1">
                                        <i class="material-symbols-outlined text-white fs-20 me-2">login</i>
                                        <span>Ingresar</span>
                                    </div>
                                </button>
                            </div>
                        </form>

                        <p class="text-center fs-13 text-secondary mt-4 mb-0">
                            <a href="{{ route('admin.login') }}" class="text-decoration-none">Acceso administrador del sistema</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.scripts')
    </body>
</html>
