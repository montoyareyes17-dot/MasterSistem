<div class="sidebar-area" id="sidebar-area">
    <div class="logo position-relative">
        <a href="{{ route('dashboard') }}" class="d-block text-decoration-none position-relative">
            <img src="assets/images/logo-icon.png" alt="logo-icon">
            <span class="logo-text fw-bold text-dark">{{ config('app.name') }}</span>
        </a>
        <button class="sidebar-burger-menu bg-transparent p-0 border-0 opacity-0 z-n1 position-absolute top-50 end-0 translate-middle-y" id="sidebar-burger-menu">
            <i data-feather="x"></i>
        </button>
    </div>

    <aside id="layout-menu" class="layout-menu menu-vertical menu active" data-simplebar>
        <ul class="menu-inner">




            @if (auth()->user()->is_superadmin)
                <li class="menu-item {{ Request::routeIs('admin.companies.*') ? 'open' : '' }}">
                    <a href="{{ route('admin.companies.index') }}" class="menu-link {{ Request::routeIs('admin.companies.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined menu-icon">domain</span>
                        <span class="title">Empresas</span>
                    </a>
                </li>
            @else
                <li class="menu-item {{ Request::routeIs('dashboard') ? 'open' : '' }}">
                    <a href="{{ route('dashboard') }}" class="menu-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                        <span class="material-symbols-outlined menu-icon">dashboard</span>
                        <span class="title">Dashboard</span>
                    </a>
                </li>

                @can('productos.acceso')
                    <li class="menu-item {{ Request::routeIs('productos.*') ? 'open' : '' }}">
                        <a href="{{ route('productos.index') }}" class="menu-link {{ Request::routeIs('productos.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">inventory_2</span>
                            <span class="title">Productos</span>
                        </a>
                    </li>
                @endcan

                @can('almacenes.acceso')
                    <li class="menu-item {{ Request::routeIs('almacenes.*') ? 'open' : '' }}">
                        <a href="{{ route('almacenes.index') }}" class="menu-link {{ Request::routeIs('almacenes.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">warehouse</span>
                            <span class="title">Almacenes</span>
                        </a>
                    </li>
                @endcan

                @can('clientes.acceso')
                    <li class="menu-item {{ Request::routeIs('clientes.*') ? 'open' : '' }}">
                        <a href="{{ route('clientes.index') }}" class="menu-link {{ Request::routeIs('clientes.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">groups</span>
                            <span class="title">Clientes</span>
                        </a>
                    </li>
                @endcan

                @canany(['proveedores.acceso', 'compras.acceso'])
                    <li class="menu-header"><span>Compras</span></li>
                @endcanany

                @can('proveedores.acceso')
                    <li class="menu-item {{ Request::routeIs('proveedores.*') ? 'open' : '' }}">
                        <a href="{{ route('proveedores.index') }}" class="menu-link {{ Request::routeIs('proveedores.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">local_shipping</span>
                            <span class="title">Proveedores</span>
                        </a>
                    </li>
                @endcan

                @can('compras.acceso')
                    <li class="menu-item {{ Request::routeIs('compras.*') ? 'open' : '' }}">
                        <a href="{{ route('compras.index') }}" class="menu-link {{ Request::routeIs('compras.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">shopping_cart</span>
                            <span class="title">Registro de Compras</span>
                        </a>
                    </li>
                @endcan

                @canany(['cotizaciones.acceso', 'ventas.acceso'])
                    <li class="menu-header"><span>Ventas</span></li>
                @endcanany

                @can('cotizaciones.acceso')
                    <li class="menu-item {{ Request::routeIs('cotizaciones.*') ? 'open' : '' }}">
                        <a href="{{ route('cotizaciones.index') }}" class="menu-link {{ Request::routeIs('cotizaciones.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">request_quote</span>
                            <span class="title">Cotizaciones</span>
                        </a>
                    </li>
                @endcan

                @can('ventas.acceso')
                    <li class="menu-item {{ Request::routeIs('ventas.*') ? 'open' : '' }}">
                        <a href="{{ route('ventas.index') }}" class="menu-link {{ Request::routeIs('ventas.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">point_of_sale</span>
                            <span class="title">Registro de Ventas</span>
                        </a>
                    </li>
                @endcan

                @can('inventario.acceso')
                    <li class="menu-header"><span>Inventario</span></li>
                    <li class="menu-item {{ Request::routeIs('inventario.*') ? 'open' : '' }}">
                        <a href="{{ route('inventario.index') }}" class="menu-link {{ Request::routeIs('inventario.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">inventory</span>
                            <span class="title">Kardex</span>
                        </a>
                    </li>
                @endcan

                @can('egresos.acceso')
                    <li class="menu-header"><span>Finanzas</span></li>
                    <li class="menu-item {{ Request::routeIs('egresos.*') ? 'open' : '' }}">
                        <a href="{{ route('egresos.index') }}" class="menu-link {{ Request::routeIs('egresos.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">payments</span>
                            <span class="title">Egresos</span>
                        </a>
                    </li>
                @endcan

                @if (auth()->user()->hasRole('admin') || auth()->user()->can('empresa.acceso'))
                    <li class="menu-header"><span>Sistema</span></li>
                @endif

                @role('admin')
                    <li class="menu-item {{ Request::routeIs('usuarios.*') ? 'open' : '' }}">
                        <a href="{{ route('usuarios.index') }}" class="menu-link {{ Request::routeIs('usuarios.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">group</span>
                            <span class="title">Usuarios</span>
                        </a>
                    </li>
                @endrole

                @can('empresa.acceso')
                    <li class="menu-item {{ Request::routeIs('empresa.*') ? 'open' : '' }}">
                        <a href="{{ route('empresa.edit') }}" class="menu-link {{ Request::routeIs('empresa.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined menu-icon">settings</span>
                            <span class="title">Mi Empresa</span>
                        </a>
                    </li>
                @endcan
            @endif

            <li class="menu-item">
                <form method="POST" action="{{ route('logout') }}" hx-boost="false">
                    @csrf
                    <button type="submit" class="menu-link logout border-0 bg-transparent w-100 text-start">
                        <span class="material-symbols-outlined menu-icon">logout</span>
                        <span class="title">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </aside>
</div>
