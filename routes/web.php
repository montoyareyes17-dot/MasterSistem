<?php

use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\EgresoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredCompanyController;
use App\Http\Controllers\Auth\SuperAdminSessionController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompanySettingsController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MovimientoStockController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredCompanyController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredCompanyController::class, 'store']);

    Route::get('/admin/login', [SuperAdminSessionController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [SuperAdminSessionController::class, 'store'])->name('admin.login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Sin restricción de permiso de módulo: la usan los formularios de
    // Compras/Cotizaciones/Ventas/Inventario para buscar productos sin
    // necesitar acceso al módulo de Productos en sí.
    Route::get('/productos/buscar', [ProductoController::class, 'buscar'])->name('productos.buscar');

    Route::middleware('permission:productos.acceso')->group(function () {
        Route::resource('productos', ProductoController::class)->except('show');
        Route::get('/productos/{producto}/kardex', [MovimientoStockController::class, 'kardex'])->name('productos.kardex');
    });

    Route::middleware('permission:inventario.acceso')->group(function () {
        Route::get('/inventario', [MovimientoStockController::class, 'index'])->name('inventario.index');
        Route::get('/inventario/crear', [MovimientoStockController::class, 'create'])->name('inventario.create');
        Route::post('/inventario', [MovimientoStockController::class, 'store'])->name('inventario.store');
    });

    Route::middleware('permission:clientes.acceso')->group(function () {
        Route::resource('clientes', ClienteController::class)->except('show');
    });

    Route::middleware('permission:almacenes.acceso')->group(function () {
        Route::resource('almacenes', AlmacenController::class)
            ->except('show')
            ->parameters(['almacenes' => 'almacen']);
    });

    Route::middleware('permission:egresos.acceso')->group(function () {
        Route::resource('egresos', EgresoController::class)
            ->except('show')
            ->parameters(['egresos' => 'egreso']);
    });

    Route::middleware('permission:proveedores.acceso')->group(function () {
        Route::resource('proveedores', ProveedorController::class)
            ->except('show')
            ->parameters(['proveedores' => 'proveedor']);
    });

    Route::middleware('permission:compras.acceso')->group(function () {
        Route::resource('compras', CompraController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::post('compras/importar-xml', [CompraController::class, 'importarXml'])->name('compras.importar-xml');
        Route::get('compras/{compra}/pdf', [CompraController::class, 'pdf'])->name('compras.pdf');
    });

    Route::middleware('permission:cotizaciones.acceso')->group(function () {
        Route::resource('cotizaciones', CotizacionController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
            ->parameters(['cotizaciones' => 'cotizacion']);
        Route::patch('/cotizaciones/{cotizacion}/enviar', [CotizacionController::class, 'enviar'])->name('cotizaciones.enviar');
        Route::patch('/cotizaciones/{cotizacion}/aprobar', [CotizacionController::class, 'aprobar'])->name('cotizaciones.aprobar');
        Route::patch('/cotizaciones/{cotizacion}/rechazar', [CotizacionController::class, 'rechazar'])->name('cotizaciones.rechazar');
        Route::get('/cotizaciones/{cotizacion}/pdf', [CotizacionController::class, 'pdf'])->name('cotizaciones.pdf');
    });

    Route::middleware('permission:ventas.acceso')->group(function () {
        Route::resource('ventas', VentaController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['ventas' => 'venta']);
        Route::get('/ventas/{venta}/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
        Route::patch('/ventas/{venta}/reenviar', [VentaController::class, 'reenviar'])->name('ventas.reenviar');
    });

    Route::middleware('permission:empresa.acceso')->group(function () {
        Route::get('/empresa', [CompanySettingsController::class, 'edit'])->name('empresa.edit');
        Route::put('/empresa', [CompanySettingsController::class, 'update'])->name('empresa.update');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('usuarios', UserController::class)->except('show');
    });

    Route::middleware('can:superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('companies', AdminCompanyController::class)->except(['show', 'destroy']);
        Route::put('/companies/{company}/users/{user}/password', [AdminCompanyController::class, 'updateUserPassword'])
            ->name('companies.users.password');
    });
});
