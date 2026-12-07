<?php
$printConfig = [
    'codigo' => '040',
    'titulo' => 'Inspección sanitaria para plazas de mercado y centrales de abastos',
    'bloques' => [
        1 => ['titulo' => 'Condiciones sanitarias de instalaciones y proceso', 'peso' => 30, 'items' => [['1_1','Localización y diseño'],['1_2','Instalaciones sanitarias']]],
        2 => ['titulo' => 'Saneamiento', 'peso' => 70, 'items' => [['2_1','Control de plagas'],['2_2','Agua potable'],['2_3','Manejo de residuos sólidos y líquidos'],['2_4','Limpieza y desinfección'],['2_5','Soportes documentales de saneamiento']]],
    ],
];
require __DIR__ . '/../formatos/plantilla_inspeccion_pdf.php';
