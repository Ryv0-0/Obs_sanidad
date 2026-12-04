<?php
declare(strict_types=1);

function renderizarFirmasAdicionalesHtml(array $datos): string
{
    $firmas = $datos['firmas_adicionales'] ?? [];
    if (!is_array($firmas)) {
        return '';
    }

    $escape = static fn(string $value): string =>
        htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $grupos = [
        'funcionario' => 'Funcionarios',
        'establecimiento' => 'Establecimiento',
    ];
    $celdas = [];

    foreach ($grupos as $categoria => $titulo) {
        $filas = $firmas[$categoria] ?? [];
        if (!is_array($filas)) {
            continue;
        }

        $numeroFirmante = 0;
        foreach ($filas as $fila) {
            if (!is_array($fila)) {
                continue;
            }
            $numeroFirmante++;
            $campos = is_array($fila['campos'] ?? null) ? $fila['campos'] : [];
            $etiquetas = is_array($fila['etiquetas'] ?? null) ? $fila['etiquetas'] : [];
            $nombre = trim(is_scalar($fila['nombre'] ?? null) ? (string)$fila['nombre'] : '');
            if ($nombre === '') {
                foreach ($campos as $clave => $valor) {
                    if (preg_match('/nombre/i', (string)$clave) && is_scalar($valor)) {
                        $nombre = trim((string)$valor);
                        break;
                    }
                }
            }
            $firma = is_string($fila['firma'] ?? null) ? $fila['firma'] : '';
            $imagen = preg_match('/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $firma)
                && strlen($firma) <= 2000000
                ? '<img src="' . $escape($firma) . '" alt="Firma de ' . $escape($nombre ?: $titulo) . '" style="display:block;max-width:180px;max-height:58px;margin:2px auto 5px">'
                : '';
            $detalle = '';
            foreach ($campos as $clave => $valor) {
                if (!is_scalar($valor) || trim((string)$valor) === '' || preg_match('/nombre/i', (string)$clave)) {
                    continue;
                }
                $etiqueta = is_scalar($etiquetas[$clave] ?? null)
                    ? trim((string)$etiquetas[$clave])
                    : ucwords(str_replace(['_', '-'], ' ', (string)$clave));
                $detalle .= '<div><strong>' . $escape($etiqueta) . ':</strong> '
                    . $escape((string)$valor) . '</div>';
            }

            if ($nombre === '' && $imagen === '' && $detalle === '') {
                continue;
            }

            $celdas[] = '<td style="width:50%;padding:8px 10px 24px;vertical-align:bottom;text-align:center">'
                . $imagen
                . ($detalle !== '' ? '<div style="margin:0 auto 6px;text-align:left;font-size:9px">' . $detalle . '</div>' : '')
                . '<div style="border-top:1px solid #333;padding-top:4px">'
                . ($nombre !== '' ? $escape($nombre) . '<br>' : '')
                . 'Firma adicional · ' . $escape($titulo) . ' ' . $numeroFirmante
                . '</div></td>';
        }
    }

    if (!$celdas) {
        return '';
    }

    $contenido = '';
    foreach (array_chunk($celdas, 2) as $par) {
        $contenido .= '<tr>' . implode('', $par);
        if (count($par) === 1) {
            $contenido .= '<td style="width:50%"></td>';
        }
        $contenido .= '</tr>';
    }

    return '<section style="page-break-inside:avoid;margin-top:18px">'
        . '<h2 style="margin:0 0 10px;padding:7px;background:#143b6e;color:#fff;font-size:12px">Firmas adicionales</h2>'
        . '<table style="width:100%;border-collapse:collapse"><tbody>' . $contenido . '</tbody></table>'
        . '</section>';
}
