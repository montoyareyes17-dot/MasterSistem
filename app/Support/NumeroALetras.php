<?php

namespace App\Support;

class NumeroALetras
{
    private const UNIDADES = [
        '', 'UN', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE', 'DIEZ',
        'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISEIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE', 'VEINTE',
    ];

    private const DECENAS = [
        '', '', '', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA',
    ];

    private const CENTENAS = [
        '', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS',
        'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS',
    ];

    public static function convertir(float $monto, string $moneda = 'SOLES'): string
    {
        $entero = (int) floor($monto);
        $centimos = (int) round(($monto - $entero) * 100);

        $letras = $entero === 0 ? 'CERO' : trim(self::convertirGrupo($entero));

        return sprintf('SON: %s CON %02d/100 %s', $letras, $centimos, $moneda);
    }

    private static function convertirGrupo(int $numero): string
    {
        if ($numero >= 1000000) {
            $millones = intdiv($numero, 1000000);
            $resto = $numero % 1000000;
            $prefijo = $millones === 1 ? 'UN MILLON' : self::convertirGrupo($millones).' MILLONES';

            return trim($prefijo.' '.self::convertirGrupo($resto));
        }

        if ($numero >= 1000) {
            $miles = intdiv($numero, 1000);
            $resto = $numero % 1000;
            $prefijo = $miles === 1 ? 'MIL' : trim(self::convertirCentenas($miles)).' MIL';

            return trim($prefijo.' '.self::convertirCentenas($resto));
        }

        return self::convertirCentenas($numero);
    }

    private static function convertirCentenas(int $numero): string
    {
        if ($numero === 100) {
            return 'CIEN';
        }

        if ($numero >= 100) {
            return trim(self::CENTENAS[intdiv($numero, 100)].' '.self::convertirDecenas($numero % 100));
        }

        return self::convertirDecenas($numero);
    }

    private static function convertirDecenas(int $numero): string
    {
        if ($numero <= 20) {
            return self::UNIDADES[$numero];
        }

        if ($numero < 30) {
            return 'VEINTI'.self::UNIDADES[$numero - 20];
        }

        $decena = intdiv($numero, 10);
        $unidad = $numero % 10;

        if ($unidad === 0) {
            return self::DECENAS[$decena];
        }

        return self::DECENAS[$decena].' Y '.self::UNIDADES[$unidad];
    }
}
