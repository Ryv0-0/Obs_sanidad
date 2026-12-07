<?php
declare(strict_types=1);

if (function_exists('iconv')) {
    ob_start(static function (string $contenido): string {
        return preg_replace_callback(
            '/(?:[\x{00C3}\x{00C2}][\x{0080}-\x{00BF}]|\x{00E2}[\p{P}\p{S}][\x{0080}-\x{00BF}\p{P}\p{S}]|\x{00E2}[\x{0080}-\x{00BF}][\x{0080}-\x{00BF}]|\x{00E2}\x{20AC}[\p{L}\p{N}\p{P}\p{S}\x{0080}-\x{00BF}\x{00A0}-\x{00FF}])/u',
            static function (array $coincidencia): string {
                $texto = $coincidencia[0];
                $origen = strpos($texto, '€') !== false ? 'Windows-1252' : 'ISO-8859-1';
                $bytes = iconv('UTF-8', $origen, $texto);
                if ($bytes === false) {
                    return $texto;
                }
                $corregido = iconv($origen, 'UTF-8', $bytes);
                return $corregido === false ? $texto : $corregido;
            },
            $contenido
        ) ?? $contenido;
    });
}
