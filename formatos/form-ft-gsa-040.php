<?php
$formConfig = [
    'codigo' => '040',
    'titulo' => 'Inspección sanitaria para plazas de mercado y centrales de abastos',
    'firmas' => [
        ['inspector_nombre', 'inspector_cedula', 'inspector_cargo', 'Funcionario que realiza la visita', 'firma_inspector'],
        ['propietario_nombre', 'propietario_cedula', 'propietario_cargo', 'Representante del establecimiento', 'firma_establecimiento'],
    ],
    'campos' => [
        'Identificación del establecimiento' => [
            ['name' => 'fecha_visita', 'label' => 'Fecha de visita', 'type' => 'date', 'default' => date('Y-m-d'), 'required' => true, 'cols' => 'col-12 col-md-4'],
            ['name' => 'acta_numero', 'label' => 'Número de acta', 'cols' => 'col-12 col-md-4'],
            ['name' => 'tipo_establecimiento', 'label' => 'Tipo de establecimiento', 'type' => 'select', 'options' => ['Plaza de mercado', 'Central de abasto'], 'required' => true],
            ['name' => 'razon_social', 'label' => 'Razón social', 'required' => true],
            ['name' => 'nombre_comercial', 'label' => 'Nombre comercial'],
            ['name' => 'cedula_nit', 'label' => 'Cédula / NIT'],
            ['name' => 'numero_inscripcion', 'label' => 'Número de inscripción'],
            ['name' => 'matricula_mercantil', 'label' => 'Matrícula mercantil'],
            ['name' => 'direccion', 'label' => 'Dirección', 'required' => true],
            ['name' => 'departamento', 'label' => 'Departamento', 'default' => 'Antioquia'],
            ['name' => 'municipio', 'label' => 'Municipio', 'default' => 'El Carmen de Viboral', 'required' => true],
            ['name' => 'telefonos', 'label' => 'Teléfonos', 'type' => 'tel'],
            ['name' => 'fax', 'label' => 'Fax'],
            ['name' => 'correo', 'label' => 'Correo electrónico', 'type' => 'email'],
            ['name' => 'propietario', 'label' => 'Propietario'],
            ['name' => 'representante_legal', 'label' => 'Representante legal'],
            ['name' => 'direccion_notificacion', 'label' => 'Dirección de notificación'],
            ['name' => 'horario', 'label' => 'Horario de funcionamiento'],
            ['name' => 'numero_trabajadores', 'label' => 'Número de trabajadores', 'type' => 'number', 'min' => 0, 'step' => 1],
        ],
        'Antecedentes y visita' => [
            ['name' => 'ultima_visita_concepto', 'label' => 'Concepto de última visita', 'type' => 'select', 'options' => ['Favorable', 'Desfavorable', 'Favorable con requerimientos', 'Otro']],
            ['name' => 'ultima_visita_fecha', 'label' => 'Fecha de última visita', 'type' => 'date'],
            ['name' => 'ultima_visita_concepto_cual', 'label' => 'Otro concepto (especifique)'],
            ['name' => 'motivo_visita', 'label' => 'Motivo de la visita', 'type' => 'checkboxes', 'options' => ['Programación', 'Solicitud del interesado', 'Solicitud oficial', 'Evaluación', 'Evento de interés en salud pública', 'Asociada a Peticiones Quejas y Reclamos - PQR', 'Solicitud de práctica de pruebas', 'Procesos sancionatorios administrativos'], 'cols' => 'col-12'],
        ],
    ],
    'bloques' => [
        1 => ['titulo' => 'Condiciones sanitarias de instalaciones y proceso', 'peso' => 30, 'items' => [['1_1', 'Localización y diseño'], ['1_2', 'Instalaciones sanitarias']]],
        2 => ['titulo' => 'Saneamiento', 'peso' => 70, 'items' => [['2_1', 'Control de plagas'], ['2_2', 'Agua potable'], ['2_3', 'Manejo de residuos sólidos y líquidos'], ['2_4', 'Limpieza y desinfección'], ['2_5', 'Soportes documentales de saneamiento']]],
    ],
];
require __DIR__ . '/../includes/formato_inspeccion_form.php';
