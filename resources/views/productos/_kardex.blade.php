<div class="modal-content" id="modalKardexContent">
    <div class="modal-header">
        <h5 class="modal-title">Kardex — {{ $producto->sku }} {{ $producto->nombre }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <h6 class="mb-2">Stock por almacén</h6>
        <div class="table-responsive mb-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Almacén</th>
                        <th scope="col">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($producto->stocks as $stock)
                        <tr>
                            <td>{{ $stock->almacen->nombre }}</td>
                            <td>{{ $stock->cantidad }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-secondary py-3">Sin stock registrado todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($producto->stocks->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th>{{ $producto->stocks->sum('cantidad') }}</th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <h6 class="mb-2">Historial de movimientos</h6>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col">Almacén</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Origen</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Stock resultante</th>
                        <th scope="col">Motivo</th>
                        <th scope="col">Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($producto->movimientos as $movimiento)
                        <tr>
                            <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $movimiento->almacen->nombre }}</td>
                            <td>
                                @if ($movimiento->tipo === 'ingreso')
                                    <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-12 fw-normal">Ingreso</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-12 fw-normal">Salida</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary p-2 fs-12 fw-normal text-capitalize">{{ $movimiento->origen }}</span>
                            </td>
                            <td class="{{ $movimiento->cantidad < 0 ? 'text-danger' : 'text-primary' }}">
                                {{ $movimiento->cantidad > 0 ? '+' : '' }}{{ $movimiento->cantidad }}
                            </td>
                            <td>{{ $movimiento->stock_resultante }}</td>
                            <td>{{ $movimiento->motivo ?? '-' }}</td>
                            <td>{{ $movimiento->usuario->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-3">Sin movimientos registrados todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
