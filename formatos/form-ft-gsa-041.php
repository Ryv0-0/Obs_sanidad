<?php
$formConfig = [
    'codigo' => '041',
    'titulo' => 'Inspección sanitaria para ensamble de menú o refrigerio',
    'permite_na' => true,
    'firmas' => [
        ['inspector_nombre', 'inspector_cedula', 'inspector_cargo', 'Funcionario que realiza la visita', 'firma_inspector'],
        ['propietario_nombre', 'propietario_cedula', 'propietario_cargo', 'Representante del establecimiento', 'firma_establecimiento'],
    ],
    'campos' => [
        'Identificación del establecimiento' => [
            ['name' => 'fecha_visita', 'label' => 'Fecha de visita', 'type' => 'date', 'default' => date('Y-m-d'), 'required' => true, 'cols' => 'col-12 col-md-4'],
            ['name' => 'acta_numero', 'label' => 'Número de acta', 'cols' => 'col-12 col-md-4'],
            ['name' => 'tipo_establecimiento', 'label' => 'Tipo de establecimiento', 'type' => 'select', 'options' => ['Ensamble menú', 'Ensamble refrigerio'], 'required' => true],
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
        1 => ['titulo' => 'Condiciones sanitarias de instalaciones y proceso', 'peso' => 10, 'items' => [['1_1', 'Localización y diseño'], ['1_2', 'Pisos y paredes'], ['1_3', 'Techos, iluminación y ventilación'], ['1_4', 'Instalaciones sanitarias']]],
        2 => ['titulo' => 'Equipos y utensilios', 'peso' => 7, 'items' => [['2_1', 'Condiciones de equipos'], ['2_2', 'Superficies de contacto con el alimento']]],
        3 => ['titulo' => 'Personal manipulador de alimentos', 'peso' => 20, 'items' => [['3_1', 'Estado de salud'], ['3_2', 'Reconocimiento médico'], ['3_3', 'Prácticas higiénicas'], ['3_4', 'Educación y capacitación']]],
        4 => ['titulo' => 'Requisitos higiénicos', 'peso' => 30, 'items' => [['4_1', 'Control de materias primas'], ['4_2', 'Prevención de contaminación cruzada'], ['4_3', 'Manejo de temperaturas'], ['4_4', 'Condiciones de almacenamiento']]],
        5 => ['titulo' => 'Saneamiento', 'peso' => 33, 'items' => [['5_1', 'Agua potable'], ['5_2', 'Residuos líquidos'], ['5_3', 'Residuos sólidos'], ['5_4', 'Control de plagas'], ['5_5', 'Limpieza y desinfección'], ['5_6', 'Soportes documentales']]],
    ],
];
require __DIR__ . '/../includes/formato_inspeccion_form.php';
