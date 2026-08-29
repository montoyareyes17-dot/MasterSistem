<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Venta;
use App\Support\NumeroALetras;
use Greenter\Model\Client\Client;
use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company as GreenterCompany;
use Greenter\Model\Response\BillResult;
use Greenter\Model\Sale\Cuota;
use Greenter\Model\Sale\FormaPagos\FormaPagoContado;
use Greenter\Model\Sale\FormaPagos\FormaPagoCredito;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\Legend;
use Greenter\Model\Sale\SaleDetail;
use Greenter\See;
use Greenter\Ws\Services\SunatEndpoints;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class FacturacionElectronicaService
{
    private const IGV = 0.18;

    /**
     * Arma el comprobante, lo firma y lo envía a SUNAT, dejando en la Venta
     * el resultado (aceptado/rechazado/error). Nunca relanza una excepción:
     * un fallo de SUNAT (red, certificado, credenciales) sólo se refleja en
     * estado_sunat, nunca revierte la venta ni el stock ya descontados.
     */
    public static function emitir(Venta $venta): void
    {
        try {
            $company = $venta->company;
            $see = self::construirSee($company);
            $invoice = self::construirInvoice($venta, $company);

            /** @var BillResult $result */
            $result = $see->send($invoice);

            self::guardarXml($venta, $see->getFactory()->getLastXml());

            if (! $result || ! $result->isSuccess()) {
                $error = $result?->getError();
                $venta->update([
                    'estado_sunat' => 'RECHAZADO',
                    'sunat_codigo_respuesta' => $error?->getCode(),
                    'sunat_descripcion_respuesta' => $error?->getMessage() ?? 'SUNAT no devolvió respuesta.',
                ]);

                return;
            }

            $cdr = $result->getCdrResponse();

            if ($result->getCdrZip()) {
                self::guardarCdr($venta, $result->getCdrZip());
            }

            $venta->update([
                'estado_sunat' => $cdr && $cdr->isAccepted() ? 'ACEPTADO' : 'RECHAZADO',
                'sunat_codigo_respuesta' => $cdr?->getCode(),
                'sunat_descripcion_respuesta' => $cdr?->getDescription(),
                'hash_cdr' => $cdr?->getId(),
            ]);
        } catch (Throwable $e) {
            report($e);
            $venta->update([
                'estado_sunat' => 'ERROR',
                'sunat_descripcion_respuesta' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Calcula el desglose de operaciones (gravadas/exoneradas/IGV/total) de
     * una venta. Única fuente de verdad reutilizada tanto para armar el XML
     * de SUNAT como para mostrar el desglose en el PDF impreso.
     *
     * @return array{gravadas: float, exoneradas: float, igv: float, total: float}
     */
    public static function calcularTotales(Venta $venta): array
    {
        $venta->loadMissing('items.producto');

        $gravadas = 0.0;
        $exoneradas = 0.0;
        $igv = 0.0;

        foreach ($venta->items as $item) {
            $valorVenta = round((float) $item->cantidad * (float) $item->precio_unitario, 2);
            $igvLinea = $item->producto->afecto_igv ? round($valorVenta * self::IGV, 2) : 0.0;

            if ($item->producto->afecto_igv) {
                $gravadas += $valorVenta;
            } else {
                $exoneradas += $valorVenta;
            }

            $igv += $igvLinea;
        }

        $gravadas = round($gravadas, 2);
        $exoneradas = round($exoneradas, 2);
        $igv = round($igv, 2);
        $total = round($gravadas + $exoneradas + $igv, 2);

        return compact('gravadas', 'exoneradas', 'igv', 'total');
    }

    private static function construirSee(Company $company): See
    {
        if (! $company->certificado_path || ! $company->usuario_sol || ! $company->clave_sol) {
            throw new RuntimeException('La empresa no tiene configurado el certificado digital o las credenciales SOL en "Mi Empresa".');
        }

        if (! $company->certificado_clave) {
            throw new RuntimeException('Falta configurar la "Clave del certificado" en Mi Empresa (no confundir con la Clave SOL: son dos contraseñas distintas).');
        }

        if (! Storage::disk('certificados')->exists($company->certificado_path)) {
            throw new RuntimeException('El archivo del certificado digital no se encuentra en el servidor. Vuelve a subirlo en "Mi Empresa".');
        }

        $pfx = Storage::disk('certificados')->get($company->certificado_path);

        // Guarda defensiva propia del servicio (no depender solo de la
        // validación del formulario de subida): un archivo vacío, corrupto o
        // demasiado grande no debe llegar a openssl_pkcs12_read.
        $tamanoMaximoBytes = 2 * 1024 * 1024;
        if ($pfx === '' || $pfx === false) {
            throw new RuntimeException('El archivo del certificado digital está vacío o no se pudo leer.');
        }
        if (strlen($pfx) > $tamanoMaximoBytes) {
            throw new RuntimeException('El archivo del certificado digital es demasiado grande (máximo 2MB).');
        }

        $certs = [];
        if (! openssl_pkcs12_read($pfx, $certs, $company->certificado_clave)) {
            throw new RuntimeException('No se pudo leer el certificado digital: la "Clave del certificado" es incorrecta o el archivo no es un .pfx/.p12 válido.');
        }

        if (empty($certs['cert']) || empty($certs['pkey'])) {
            throw new RuntimeException('El certificado digital no contiene un certificado y/o una clave privada válidos.');
        }

        $pem = $certs['cert'].$certs['pkey'];

        $cachePath = storage_path('app/greenter-cache');
        if (! is_dir($cachePath)) {
            mkdir($cachePath, 0755, true);
        }

        $see = new See();
        $see->setService($company->modo_sunat === 'produccion' ? SunatEndpoints::FE_PRODUCCION : SunatEndpoints::FE_BETA);
        $see->setCertificate($pem);
        $see->setClaveSOL($company->ruc, $company->usuario_sol, $company->clave_sol);
        $see->setCachePath($cachePath);

        return $see;
    }

    private static function construirInvoice(Venta $venta, Company $company): Invoice
    {
        $venta->loadMissing(['cliente', 'items.producto']);

        $greenterCompany = (new GreenterCompany())
            ->setRuc($company->ruc)
            ->setRazonSocial($company->razon_social)
            ->setAddress(
                (new Address())
                    ->setUbigueo($company->ubigeo)
                    ->setDireccion($company->direccion)
            );

        $cliente = $venta->cliente;
        $client = (new Client())
            ->setTipoDoc($cliente->tipo_documento === 'RUC' ? '6' : '1')
            ->setNumDoc($cliente->documento)
            ->setRznSocial($cliente->nombre)
            ->setAddress((new Address())->setDireccion($cliente->direccion));

        $details = [];

        foreach ($venta->items as $item) {
            $producto = $item->producto;
            $valorVenta = round((float) $item->cantidad * (float) $item->precio_unitario, 2);
            $igvLinea = $producto->afecto_igv ? round($valorVenta * self::IGV, 2) : 0.0;
            $tipAfeIgv = $producto->afecto_igv ? '10' : '20';

            $details[] = (new SaleDetail())
                ->setCodProducto($producto->sku)
                ->setUnidad(config('sunat_unidades_medida.'.$producto->unidad_medida, config('sunat_unidades_medida.default')))
                ->setCantidad((float) $item->cantidad)
                ->setDescripcion($producto->nombre)
                ->setMtoValorUnitario((float) $item->precio_unitario)
                ->setMtoValorVenta($valorVenta)
                ->setMtoBaseIgv($valorVenta)
                ->setPorcentajeIgv($producto->afecto_igv ? self::IGV * 100 : 0)
                ->setIgv($igvLinea)
                ->setTipAfeIgv($tipAfeIgv)
                ->setTotalImpuestos($igvLinea)
                ->setMtoPrecioUnitario(round((float) $item->precio_unitario + ($producto->afecto_igv ? $item->precio_unitario * self::IGV : 0), 2));
        }

        $totales = self::calcularTotales($venta);
        $mtoOperGravadas = $totales['gravadas'];
        $mtoOperExoneradas = $totales['exoneradas'];
        $mtoIGV = $totales['igv'];
        $valorVentaTotal = round($mtoOperGravadas + $mtoOperExoneradas, 2);
        $total = $totales['total'];
        $moneda = $company->moneda ?: 'PEN';

        $invoice = (new Invoice())
            ->setUblVersion('2.1')
            ->setTipoOperacion('0101')
            ->setTipoDoc($venta->tipo_documento === 'FACTURA' ? '01' : '03')
            ->setSerie($venta->serie)
            ->setCorrelativo((string) $venta->correlativo)
            ->setFechaEmision($venta->fecha->toDateTime())
            ->setTipoMoneda($moneda)
            ->setCompany($greenterCompany)
            ->setClient($client)
            ->setMtoOperGravadas($mtoOperGravadas)
            ->setMtoOperExoneradas($mtoOperExoneradas)
            ->setMtoIGV($mtoIGV)
            ->setTotalImpuestos($mtoIGV)
            ->setValorVenta($valorVentaTotal)
            ->setSubTotal($total)
            ->setMtoImpVenta($total)
            ->setDetails($details)
            ->setLegends([
                (new Legend())->setCode('1000')->setValue(NumeroALetras::convertir($total, $moneda === 'USD' ? 'DOLARES' : 'SOLES')),
            ]);

        if ($cliente->tipo_cobranza === 'CREDITO') {
            $fechaPago = $venta->fecha->copy()->addDays($cliente->dias_credito ?: 30);

            $invoice->setFormaPago(new FormaPagoCredito($total, $moneda));
            $invoice->setCuotas([
                (new Cuota())->setMoneda($moneda)->setMonto($total)->setFechaPago($fechaPago->toDateTime()),
            ]);
        } else {
            $invoice->setFormaPago(new FormaPagoContado());
        }

        return $invoice;
    }

    private static function guardarXml(Venta $venta, ?string $xml): void
    {
        if (! $xml) {
            return;
        }

        $path = "ventas-xml/{$venta->company_id}/{$venta->serie}-{$venta->correlativo}.xml";
        Storage::disk('local')->put($path, $xml);
        $venta->xml_path = $path;
        $venta->save();
    }

    private static function guardarCdr(Venta $venta, string $zipBytes): void
    {
        $path = "ventas-cdr/{$venta->company_id}/R-{$venta->serie}-{$venta->correlativo}.zip";
        Storage::disk('local')->put($path, $zipBytes);
        $venta->cdr_path = $path;
        $venta->save();
    }
}
