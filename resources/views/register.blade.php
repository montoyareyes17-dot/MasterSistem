<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Trezo - Laravel Admin Dashboard Template</title>
        <!-- Styles -->
        @include('partials.styles')
    </head>
    <body class="boxed-size bg-white">
        @include('partials.preloader')

        <div class="container">
            <div class="main-content d-flex flex-column p-0">
                <div class="m-auto m-1230">
                    <div class="row align-items-center">
                        <div class="col-lg-6 d-none d-lg-block">
                            <img src="assets/images/register.jpg" class="rounded-3" alt="register">
                        </div>
                        <div class="col-lg-6">
                            <div class="mw-480 ms-lg-auto">
                                <a href="index" class="d-inline-block mb-4">
                                    <img src="assets/images/logo.svg" class="rounded-3 for-light-logo" alt="login">
                                    <img src="assets/images/white-logo.svg" class="rounded-3 for-dark-logo" alt="login">
                                </a>
                                <h3 class="fs-28 mb-2">Registra tu empresa</h3>
                                <p class="fw-medium fs-16 mb-4">Crea la cuenta de tu empresa y tu usuario administrador</p>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label class="label text-secondary">Razón Social / Nombre de la empresa</label>
                                        <input type="text" name="razon_social" value="{{ old('razon_social') }}" class="form-control" placeholder="Ej. Comercial Los Andes S.A.C.">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="label text-secondary">RUC *</label>
                                        <input type="text" name="ruc" value="{{ old('ruc') }}" class="form-control" placeholder="20123456789">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="label text-secondary">Tu nombre completo</label>
                                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nombre del administrador">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="label text-secondary">Usuario (para iniciar sesión)</label>
                                        <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="tu.usuario">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="label text-secondary">Correo electrónico</label>
                                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="tu@empresa.com">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="label text-secondary">Contraseña</label>
                                        <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="label text-secondary">Confirmar contraseña</label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repite la contraseña">
                                    </div>
                                    <div class="form-group mb-3">
                                        <button type="submit" class="btn btn-primary fw-medium py-2 px-3 w-100">
                                            <div class="d-flex align-items-center justify-content-center py-1">
                                                <i class="material-symbols-outlined text-white fs-20 me-2">person_4</i>
                                                <span>Registrar empresa</span>
                                            </div>
                                        </button>
                                    </div>
                                    <div class="form-group">
                                        <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="fw-medium text-primary text-decoration-none">Iniciar sesión</a></p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="theme-settings-btn p-0 border-0 bg-transparent position-absolute" style="right: 30px; bottom: 30px;" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling">
            <i class="material-symbols-outlined bg-primary wh-35 lh-35 text-white rounded-1" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Click On Theme Settings">settings</i>
        </button>

        
        @include('partials.theme_settings')
        @include('partials.scripts')
    </body>
</html>
