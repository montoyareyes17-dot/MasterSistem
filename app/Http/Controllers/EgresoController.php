<?php

namespace App\Http\Controllers;

use App\Models\Egreso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class EgresoController extends Controller
{
    public function index(Request $request): View
    {
        $mes = $request->input('mes') ?: now()->format('Y-m');
        $inicioMes = Carbon::createFromFormat('Y-m', $mes)->startOfMonth();
        $finMes = $inicioMes->copy()->endOfMonth();

        $egresos = Egreso::with('usuario')
            ->whereBetween('fecha', [$inicioMes->format('Y-m-d'), $finMes->format('Y-m-d')])
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();

        $totalMes = $egresos->sum('monto');

        $porCategoria = Egreso::whereBetween('fecha', [$inicioMes->format('Y-m-d'), $finMes->format('Y-m-d')])
            ->selectRaw('categoria, SUM(monto) as total')
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->pluck('total', 'categoria');

        $porMetodoPago = Egreso::whereBetween('fecha', [$inicioMes->format('Y-m-d'), $finMes->format('Y-m-d')])
            ->selectRaw('metodo_pago, SUM(monto) as total')
            ->groupBy('metodo_pago')
            ->orderByDesc('total')
            ->pluck('total', 'metodo_pago');

        $mesesConDatos = Egreso::selectRaw("DISTINCT DATE_FORMAT(fecha, '%Y-%m') as mes")
            ->orderByDesc('mes')
            ->pluck('mes');

        if (! $mesesConDatos->contains($mes)) {
            $mesesConDatos = $mesesConDatos->push($mes)->sortDesc()->values();
        }

        return view('egresos.index', [
            'egresos' => $egresos,
            'mes' => $mes,
            'totalMes' => $totalMes,
            'porCategoria' => $porCategoria,
            'porMetodoPago' => $porMetodoPago,
            'mesesConDatos' => $mesesConDatos,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('egresos.index');
        }

        return view('egresos._modal', ['egreso' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        if ($request->hasFile('comprobante')) {
            $data['comprobante_path'] = $request->file('comprobante')->store('egresos', 'public');
        }

        $data['user_id'] = $request->user()->id;

        Egreso::create($data);

        return redirect()->route('egresos.index', ['mes' => substr($data['fecha'], 0, 7)])->with('status', 'Egreso registrado correctamente.');
    }

    public function edit(Request $request, Egreso $egreso): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('egresos.index');
        }

        return view('egresos._modal', compact('egreso'));
    }

    public function update(Request $request, Egreso $egreso): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        if ($request->hasFile('comprobante')) {
            if ($egreso->comprobante_path) {
                Storage::disk('public')->delete($egreso->comprobante_path);
            }

            $data['comprobante_path'] = $request->file('comprobante')->store('egresos', 'public');
        }

        $egreso->update($data);

        return redirect()->route('egresos.index', ['mes' => substr($data['fecha'], 0, 7)])->with('status', 'Egreso actualizado correctamente.');
    }

    public function destroy(Egreso $egreso): RedirectResponse
    {
        if ($egreso->comprobante_path) {
            Storage::disk('public')->delete($egreso->comprobante_path);
        }

        $mes = $egreso->fecha->format('Y-m');
        $egreso->delete();

        return redirect()->route('egresos.index', ['mes' => $mes])->with('status', 'Egreso eliminado.');
    }

    /**
     * Valida los datos del formulario. En caso de error, redirige explícitamente
     * al listado (en vez de usar back(), que apuntaría al endpoint del
     * fragmento del modal si esa fue la última petición GET registrada).
     */
    private function validateData(Request $request): array|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'fecha' => ['required', 'date'],
            'categoria' => ['required', 'string', 'in:'.implode(',', array_keys(config('egreso_categorias')))],
            'descripcion' => ['required', 'string', 'max:200'],
            'beneficiario' => ['nullable', 'string', 'max:150'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'metodo_pago' => ['required', 'string', 'in:'.implode(',', array_keys(config('egreso_metodos_pago')))],
            'comprobante' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('egresos.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        unset($data['comprobante']);

        return $data;
    }
}
