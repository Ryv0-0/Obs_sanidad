<?php
$printConfig = [
    'codigo' => '026',
    'titulo' => 'Acta de toma de muestra para ETS',
    'firmas' => [
        ['entidad_nombre', 'entidad_cedula', 'entidad_cargo', 'Entidad de Salud', 'firma_entidad'],
        ['establecimiento_nombre', 'establecimiento_cedula', 'establecimiento_cargo', 'Establecimiento', 'firma_establecimiento'],
        ['laboratorio_nombre', 'laboratorio_cedula', 'laboratorio_cargo', 'Recibe en laboratorio', 'firma_laboratorio'],
    ],
];
require __DIR__ . '/../includes/plantilla_inspeccion_pdf.php';
