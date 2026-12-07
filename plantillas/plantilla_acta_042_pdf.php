<?php
$printConfig = [
    'codigo' => '042',
    'titulo' => 'Diagnóstico para expendio de carne y productos cárnicos comestibles',
    'firmas' => [
        ['funcionario_nombre', 'funcionario_cedula', 'funcionario_cargo', 'Funcionario fiscalizador', 'firma_funcionario'],
        ['responsable_nombre', 'responsable_cedula', 'responsable_cargo', 'Responsable del establecimiento', 'firma_responsable'],
    ],
];
require __DIR__ . '/../formatos/plantilla_inspeccion_pdf.php';
