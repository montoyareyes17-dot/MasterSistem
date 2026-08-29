<?php

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;

/**
 * Lee el XML UBL 2.1 de un comprobante electrónico SUNAT (Factura/Boleta)
 * y extrae la cabecera y el detalle de ítems, para evitar transcribir
 * manualmente los datos de una compra.
 */
class ComprobanteXmlService
{
    private const TIPOS_DOCUMENTO = [
        '01' => 'FACTURA',
        '03' => 'BOLETA',
        '09' => 'GUIA',
    ];

    private const NAMESPACES = [
        'cbc' => 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2',
        'cac' => 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2',
    ];

    /**
     * @return array{
     *     ruc_emisor: string,
     *     razon_social_emisor: string,
     *     direccion_emisor: ?string,
     *     tipo_documento: ?string,
     *     numero_documento: string,
     *     fecha_emision: ?string,
     *     moneda: string,
     *     observaciones: ?string,
     *     igv: float,
     *     total: float,
     *     items: list<array{codigo: ?string, descripcion: string, cantidad: float, precio_unitario: float, subtotal: float}>,
     * }
     */
    public function leer(string $contenidoXml): array
    {
        $xml = $this->cargarXml($contenidoXml);

        if (! str_ends_with($xml->getName(), 'Invoice')) {
            throw new RuntimeException('Solo se admiten comprobantes de tipo Factura o Boleta (Invoice UBL). Este XML es de tipo "'.$xml->getName().'".');
        }

        $cbc = $xml->children(self::NAMESPACES['cbc']);
        $cac = $xml->children(self::NAMESPACES['cac']);

        $proveedorParty = $cac->AccountingSupplierParty->children(self::NAMESPACES['cac'])->Party
            ->children(self::NAMESPACES['cac']);

        $rucEmisor = (string) ($proveedorParty->PartyIdentification->children(self::NAMESPACES['cbc'])->ID ?? '');
        $razonSocialEmisor = (string) ($proveedorParty->PartyLegalEntity->children(self::NAMESPACES['cbc'])->RegistrationName ?? '');
        $direccionEmisor = (string) ($proveedorParty->PartyLegalEntity->children(self::NAMESPACES['cac'])
            ->RegistrationAddress->children(self::NAMESPACES['cac'])
            ->AddressLine->children(self::NAMESPACES['cbc'])->Line ?? '');

        $tipoCodigo = (string) ($cbc->InvoiceTypeCode ?? '');
        $tipoDocumento = self::TIPOS_DOCUMENTO[substr($tipoCodigo, 0, 2)] ?? null;

        $moneda = (string) ($cbc->DocumentCurrencyCode ?? 'PEN');

        return [
            'ruc_emisor' => trim($rucEmisor),
            'razon_social_emisor' => trim($razonSocialEmisor),
            'direccion_emisor' => $direccionEmisor !== '' ? trim($direccionEmisor) : null,
            'tipo_documento' => $tipoDocumento,
            'numero_documento' => trim((string) ($cbc->ID ?? '')),
            'fecha_emision' => $this->fechaComoIso((string) ($cbc->IssueDate ?? '')),
            'moneda' => $moneda,
            'observaciones' => $this->leerObservaciones($cbc),
            'igv' => $this->montoTotalImpuesto($xml),
            'total' => $this->aFloat($cac->LegalMonetaryTotal->children(self::NAMESPACES['cbc'])->PayableAmount ?? 0),
            'items' => $this->leerItems($xml),
        ];
    }

    /**
     * SUNAT usa varios cbc:Note: uno con el monto en letras (languageLocaleID="1000"),
     * otro con motivos de detracción/otros (languageLocaleID="2006"), y uno libre sin
     * atributo que es la observación/descripción general del comprobante.
     */
    private function leerObservaciones(SimpleXMLElement $cbc): ?string
    {
        foreach ($cbc->Note as $nota) {
            $atributos = $nota->attributes();
            if (! isset($atributos['languageLocaleID'])) {
                $texto = trim((string) $nota);

                return $texto !== '' ? $texto : null;
            }
        }

        return null;
    }

    private function cargarXml(string $contenido): SimpleXMLElement
    {
        $anterior = libxml_use_internal_errors(true);

        try {
            $xml = simplexml_load_string($contenido, SimpleXMLElement::class, LIBXML_NONET);
        } finally {
            libxml_use_internal_errors($anterior);
        }

        if ($xml === false) {
            throw new RuntimeException('El archivo no es un XML válido.');
        }

        return $xml;
    }

    private function montoTotalImpuesto(SimpleXMLElement $xml): float
    {
        $cac = $xml->children(self::NAMESPACES['cac']);

        foreach ($cac->TaxTotal as $taxTotal) {
            $monto = $taxTotal->children(self::NAMESPACES['cbc'])->TaxAmount ?? null;
            if ($monto !== null) {
                return $this->aFloat($monto);
            }
        }

        return 0.0;
    }

    /**
     * @return list<array{numero_linea: ?int, codigo: ?string, descripcion: string, cantidad: float, precio_unitario: float, subtotal: float}>
     */
    private function leerItems(SimpleXMLElement $xml): array
    {
        $items = [];

        foreach ($xml->children(self::NAMESPACES['cac'])->InvoiceLine as $linea) {
            $cbcLinea = $linea->children(self::NAMESPACES['cbc']);
            $cacLinea = $linea->children(self::NAMESPACES['cac']);

            $item = $cacLinea->Item->children(self::NAMESPACES['cac']);
            $itemCbc = $cacLinea->Item->children(self::NAMESPACES['cbc']);

            $numeroLinea = (string) ($cbcLinea->ID ?? '');
            $codigo = (string) ($item->SellersItemIdentification->children(self::NAMESPACES['cbc'])->ID ?? '');
            $descripcion = (string) ($itemCbc->Description ?? '');

            $cantidad = $this->aFloat($cbcLinea->InvoicedQuantity ?? 0);
            $subtotal = $this->aFloat($cbcLinea->LineExtensionAmount ?? 0);

            $precioUnitario = $this->aFloat(
                $cacLinea->Price->children(self::NAMESPACES['cbc'])->PriceAmount ?? 0
            );

            if ($precioUnitario <= 0 && $cantidad > 0) {
                $precioUnitario = round($subtotal / $cantidad, 4);
            }

            $items[] = [
                'numero_linea' => $numeroLinea !== '' ? (int) $numeroLinea : null,
                'codigo' => $codigo !== '' ? trim($codigo) : null,
                'descripcion' => trim($descripcion),
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'subtotal' => $subtotal,
            ];
        }

        return $items;
    }

    private function fechaComoIso(string $fecha): ?string
    {
        if ($fecha === '') {
            return null;
        }

        // cbc:IssueDate ya viene en formato ISO (YYYY-MM-DD) según UBL.
        return preg_match('/^\d{4}-\d{2}-\d{2}/', $fecha) === 1 ? substr($fecha, 0, 10) : null;
    }

    private function aFloat(mixed $valor): float
    {
        return (float) (string) $valor;
    }
}
