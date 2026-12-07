<?php
$printConfig = [
    'codigo' => '037',
    'titulo' => 'Inspección para almacenamiento de alimentos y bebidas',
    'bloques' => [
        1 => ['titulo' => 'Condiciones sanitarias de instalaciones y proceso', 'peso' => 17, 'items' => [['1_1','Localización y diseño'],['1_2','Pisos y paredes'],['1_3','Techos, iluminación y ventilación'],['1_4','Instalaciones sanitarias']]],
        2 => ['titulo' => 'Equipos y utensilios', 'peso' => 7, 'items' => [['2_1','Condiciones de equipos']]],
        3 => ['titulo' => 'Personal manipulador de alimentos', 'peso' => 22, 'items' => [['3_1','Estado de salud'],['3_2','Reconocimiento médico'],['3_3','Prácticas higiénicas'],['3_4','Educación y capacitación']]],
        4 => ['titulo' => 'Requisitos higiénicos', 'peso' => 23, 'items' => [['4_1','Recepción y requisitos legales'],['4_2','Condiciones de almacenamiento'],['4_3','Conservación de productos']]],
        5 => ['titulo' => 'Saneamiento', 'peso' => 31, 'items' => [['5_1','Agua potable'],['5_2','Residuos líquidos'],['5_3','Residuos sólidos'],['5_4','Control de plagas'],['5_5','Limpieza y desinfección'],['5_6','Soportes documentales']]],
    ],
];
require __DIR__ . '/../formatos/plantilla_inspeccion_pdf.php';
