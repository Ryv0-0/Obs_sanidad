<?php
function renderizarFirmaPdf(array $datos, array $claves, string $alt = 'Firma'): string
{
    foreach ($claves as $clave) {
        $imagen = $datos[$clave] ?? '';
        if (is_string($imagen) && preg_match('/^data:image\/(?:png|jpeg);base64,[A-Za-z0-9+\/=]+$/', $imagen)) {
            $src = htmlspecialchars($imagen, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $texto = htmlspecialchars($alt, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            return '<img src="' . $src . '" alt="' . $texto . '" style="display:block;max-width:200px;max-height:60px;object-fit:contain;margin:4px auto">';
        }
    }
    return '';
}