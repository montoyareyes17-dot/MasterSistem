<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class CompanySettingsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('empresa.edit', ['company' => $request->user()->company]);
    }

    public function update(Request $request): RedirectResponse
    {
        $company = $request->user()->company;

        $data = $request->validate([
            'razon_social' => ['required', 'string', 'max:150'],
            'ruc' => ['required', 'string', 'regex:/^(10|15|17|20)\d{9}$/'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'web' => ['nullable', 'string', 'max:150'],
            'dias_vigencia_cotizacion' => ['required', 'integer', 'min:1', 'max:365'],
            'logo_posicion' => ['required', 'in:izquierda,derecha'],
            'formato_impresion' => ['required', 'in:A4,TICKET_80MM,TICKET_58MM'],
            'color_primario' => ['required', 'string', 'max:7'],
            'color_secundario' => ['required', 'string', 'max:7'],
            'moneda' => ['required', 'string', 'max:3'],
            'datos_bancarios' => ['nullable', 'string', 'max:1000'],
            'metodo_pago_movil' => ['nullable', 'in:YAPE,PLIN'],
            'numero_pago_movil' => ['nullable', 'required_with:metodo_pago_movil', 'string', 'max:20'],
            'terminos_condiciones' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'max:1024'],
            'qr_pago' => ['nullable', 'image', 'max:1024', 'prohibited_unless:metodo_pago_movil,YAPE,PLIN'],
            'firma' => ['nullable', 'image', 'max:1024'],
            'modo_sunat' => ['required', 'in:beta,produccion'],
            'ubigeo' => ['required', 'string', 'size:6'],
            'usuario_sol' => ['nullable', 'string', 'max:20'],
            'clave_sol' => ['nullable', 'string', 'max:50'],
            'serie_boleta' => ['nullable', 'string', 'size:4', 'regex:/^B[0-9]{3}$/'],
            'serie_factura' => ['nullable', 'string', 'size:4', 'regex:/^F[0-9]{3}$/'],
            'certificado' => ['nullable', File::default()->extensions(['pfx', 'p12'])->max(2048)],
            'certificado_clave' => ['nullable', 'string', 'max:100'],
        ], [
            'serie_boleta.regex' => 'La serie de Boletas debe empezar con B seguido de 3 dígitos (ej. B001), tal como lo exige SUNAT.',
            'serie_factura.regex' => 'La serie de Facturas debe empezar con F seguido de 3 dígitos (ej. F001), tal como lo exige SUNAT.',
            'ruc.regex' => 'El RUC debe tener 11 dígitos y empezar con 10, 15, 17 o 20.',
        ]);

        foreach (['logo' => 'logo_path', 'qr_pago' => 'qr_pago_path', 'firma' => 'firma_path'] as $campo => $columna) {
            if ($request->hasFile($campo)) {
                if ($company->{$columna}) {
                    Storage::disk('public')->delete($company->{$columna});
                }

                $data[$columna] = $request->file($campo)->store($campo === 'logo' ? 'logos' : $campo, 'public');
            }

            unset($data[$campo]);
        }

        // Sin método de pago móvil no tiene sentido conservar un QR de Yape/Plin.
        if (empty($data['metodo_pago_movil']) && $company->qr_pago_path) {
            Storage::disk('public')->delete($company->qr_pago_path);
            $data['qr_pago_path'] = null;
        }

        if ($request->hasFile('certificado')) {
            if ($company->certificado_path) {
                Storage::disk('certificados')->delete($company->certificado_path);
            }

            $data['certificado_path'] = $request->file('certificado')->store((string) $company->id, 'certificados');
        }
        unset($data['certificado']);

        if (! $request->filled('certificado_clave')) {
            unset($data['certificado_clave']);
        }

        if (! $request->filled('clave_sol')) {
            unset($data['clave_sol']);
        }

        $company->update($data);

        return redirect()->route('empresa.edit')->with('status', 'Datos de la empresa actualizados.');
    }
}
