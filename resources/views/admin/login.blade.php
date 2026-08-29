<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Acceso administrador - {{ config('app.name') }}</title>
        @include('partials.styles')
    </head>
    <body class="boxed-size bg-white">
        @include('partials.preloader')

        <div class="container">
            <div class="main-content d-flex flex-column p-0" style="min-height: 100vh;">
                <div class="m-auto" style="max-width: 400px; width: 100%;">
                    <div class="text-center mb-4">
                        <span class="material-symbols-outlined fs-28 text-primary">admin_panel_settings</span>
                        <h3 class="fs-24 mt-2 mb-1">Acceso administrador</h3>
                        <p class="text-secondary fs-14 mb-0">Panel interno de {{ config('app.name') }} — no es para clientes</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="label text-secondary">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" autofocus>
                        </div>
                        <div class="form-group mb-3">
                            <label class="label text-secondary">Contraseña</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary fw-medium py-2 px-3 w-100">Ingresar</button>
                        </div>
                    </form>

                    <p class="text-center fs-13 text-secondary mt-4">
                        <a href="{{ route('login') }}" class="text-decoration-none">← Volver al ingreso de empresas</a>
                    </p>
                </div>
            </div>
        </div>

        @include('partials.scripts')
    </body>
</html>
