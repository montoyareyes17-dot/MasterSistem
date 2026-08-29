<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('page-title') - {{ config('app.name') }}</title>
        <!-- Styles -->
        @include('partials.styles')
        <script src="{{ url('/assets/js/htmx.min.js') }}"></script>
    </head>
    <body class="boxed-size" hx-boost="true" hx-target="#main-content" hx-select="#main-content" hx-swap="innerHTML show:window:top">
        @include('partials.preloader')
        @include('partials.sidebar')

        <div class="container-fluid">
            <div class="main-content d-flex flex-column">
                <!-- Start Header Area -->
                @include('partials.header')
                <!-- End Header Area -->

                <div class="main-content-container overflow-hidden" id="main-content">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                        <h3 class="mb-0">@yield('page-title')</h3>
                    </div>

                    @if (session('status'))
                        <script>
                            Swal.fire({
                                position: 'top-right',
                                icon: 'success',
                                title: @json(session('status')),
                                showConfirmButton: false,
                                timer: 2000,
                                toast: true,
                            });
                        </script>
                    @endif

                    @if (session('status_error'))
                        <script>
                            Swal.fire({
                                position: 'top-right',
                                icon: 'error',
                                title: @json(session('status_error')),
                                showConfirmButton: false,
                                timer: 3500,
                                toast: true,
                            });
                        </script>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>

                <div class="flex-grow-1"></div>

                <!-- Start Footer Area -->
                @include('partials.footer')
                <!-- End Footer Area -->
            </div>
        </div>

        @include('partials.theme_settings')
        @include('partials.scripts')

        <script>
            function actualizarMenuActivo() {
                document.querySelectorAll('#sidebar-area .menu-item').forEach(function (item) {
                    var link = item.querySelector('.menu-link[href]');
                    if (!link) return;

                    var path = new URL(link.href, window.location.origin).pathname;
                    var isActive = window.location.pathname === path
                        || window.location.pathname.startsWith(path + '/');

                    // El estilo "seleccionado" de la plantilla Trezo requiere
                    // AMBAS clases: 'open' en el <li> y 'active' en el <a>.
                    link.classList.toggle('active', isActive);
                    item.classList.toggle('open', isActive);
                });
            }

            // 'htmx:afterSettle' a veces se dispara antes de que la URL quede
            // actualizada; 'htmx:pushedIntoHistory' y 'popstate' son los eventos
            // que garantizan que la URL ya cambió antes de recalcular el activo.
            document.body.addEventListener('htmx:afterSettle', actualizarMenuActivo);
            document.body.addEventListener('htmx:pushedIntoHistory', actualizarMenuActivo);
            window.addEventListener('popstate', actualizarMenuActivo);

            var datatableLangES = {
                sEmptyTable: 'No hay datos disponibles en la tabla',
                sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                sInfoEmpty: 'Mostrando 0 registros',
                sInfoFiltered: '(filtrado de _MAX_ registros totales)',
                sLengthMenu: 'Mostrar _MENU_ registros',
                sLoadingRecords: 'Cargando...',
                sProcessing: 'Procesando...',
                sSearch: 'Buscar:',
                sZeroRecords: 'No se encontraron resultados',
                oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' },
            };

            function inicializarDataTables() {
                if (typeof $ === 'undefined' || !$.fn || !$.fn.DataTable) return;

                document.querySelectorAll('table[data-datatable]').forEach(function (tabla) {
                    if ($.fn.DataTable.isDataTable(tabla)) {
                        $(tabla).DataTable().destroy();
                    }

                    $(tabla).DataTable({
                        language: datatableLangES,
                        order: [],
                        columnDefs: [{ orderable: false, targets: -1 }],
                    });
                });
            }

            // Bootstrap deja un backdrop y clases en <body> cuando un modal está
            // abierto; si htmx reemplaza el contenido (donde vive el modal) antes
            // de cerrarlo prolijamente, esos residuos quedan pegados en pantalla.
            function limpiarResiduosDeModal() {
                document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
                document.body.classList.remove('modal-open');
                document.body.style.removeProperty('padding-right');
                document.body.style.removeProperty('overflow');
            }

            document.addEventListener('DOMContentLoaded', inicializarDataTables);
            document.body.addEventListener('htmx:afterSettle', inicializarDataTables);

            // Solo limpiar residuos de modal cuando se reemplaza el contenido
            // principal (navegación real). Si NO se hace este chequeo, la
            // limpieza también se dispara al abrir un modal (que carga su
            // contenido con su propia petición htmx dirigida al modal), y
            // el fondo oscuro desaparece apenas un instante después de abrirse.
            document.body.addEventListener('htmx:beforeSwap', function (event) {
                if (event.detail.target && event.detail.target.id === 'main-content') {
                    limpiarResiduosDeModal();
                }
            });
        </script>
    </body>
</html>
