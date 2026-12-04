<?php
declare(strict_types=1);

function renderizarEvidenciasFotograficasHtml(array $datos): string
{
    $evidencias = $datos['evidencias_fotograficas'] ?? [];
    if (is_string($evidencias)) {
        $evidencias = json_decode($evidencias, true);
    }
    if (!is_array($evidencias)) {
        return '';
    }

    $escape = static fn(string $value): string =>
        htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $figuras = [];
    foreach (array_slice($evidencias, 0, 10) as $evidencia) {
        if (!is_array($evidencia)) {
            continue;
        }
        $src = $evidencia['src'] ?? '';
        if (
            !is_string($src) ||
            strlen($src) > 450000 ||
            !preg_match('#^data:image/(?:jpeg|png|webp);base64,[A-Za-z0-9+/=]+$#', $src)
        ) {
            continue;
        }

        $nombre = trim(is_scalar($evidencia['nombre'] ?? null)
            ? (string)$evidencia['nombre']
            : '');
        $figuras[] = '<figure style="margin:0;padding:8px;border:1px solid #cbd5e1;border-radius:6px;page-break-inside:avoid;text-align:center">'
            . '<img src="' . $escape($src) . '" alt="Evidencia fotográfica" style="display:block;width:100%;height:auto;max-height:620px;object-fit:contain">'
            . ($nombre !== '' ? '<figcaption style="margin-top:5px;font-size:10px;color:#475569">' . $escape($nombre) . '</figcaption>' : '')
            . '</figure>';
    }

    if (!$figuras) {
        return '';
    }

    return '<section style="margin:18px 0;page-break-inside:avoid">'
        . '<h2 style="margin:0 0 10px;padding:7px;background:#143b6e;color:#fff;font-size:12px">Evidencias fotográficas</h2>'
        . '<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px">'
        . implode('', $figuras)
        . '</div></section>';
}
