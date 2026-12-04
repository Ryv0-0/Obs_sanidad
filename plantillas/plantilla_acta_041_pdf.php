<?php
$printConfig = [
    'codigo' => '041',
    'titulo' => 'Inspección sanitaria para ensamble de menú o refrigerio',
    'permite_na' => true,
    'bloques' => [
        1 => ['titulo' => 'Condiciones sanitarias de instalaciones y proceso', 'peso' => 10, 'items' => [['1_1','Localización y diseño'],['1_2','Pisos y paredes'],['1_3','Techos, iluminación y ventilación'],['1_4','Instalaciones sanitarias']]],
        2 => ['titulo' => 'Equipos y utensilios', 'peso' => 7, 'items' => [['2_1','Condiciones de equipos'],['2_2','Superficies de contacto con el alimento']]],
        3 => ['titulo' => 'Personal manipulador de alimentos', 'peso' => 20, 'items' => [['3_1','Estado de salud'],['3_2','Reconocimiento médico'],['3_3','Prácticas higiénicas'],['3_4','Educación y capacitación']]],
        4 => ['titulo' => 'Requisitos higiénicos', 'peso' => 30, 'items' => [['4_1','Control de materias primas'],['4_2','Prevención de contaminación cruzada'],['4_3','Manejo de temperaturas'],['4_4','Condiciones de almacenamiento']]],
        5 => ['titulo' => 'Saneamiento', 'peso' => 33, 'items' => [['5_1','Agua potable'],['5_2','Residuos líquidos'],['5_3','Residuos sólidos'],['5_4','Control de plagas'],['5_5','Limpieza y desinfección'],['5_6','Soportes documentales']]],
    ],
];
require __DIR__ . '/../includes/plantilla_inspeccion_pdf.php';
