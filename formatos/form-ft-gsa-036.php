<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-036.php
 * FORMATO: ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO PARA EXPENDIOS DE ALIMENTOS Y BEBIDAS
 * CÓDIGO INTERNO: C: FT-GSA-036 V:1 F Marzo 2026
 */
require_once __DIR__ . '/../config.php';
$idEdicion036 = $_GET['id'] ?? '';
$datosEdicion036 = [];
if ($idEdicion036 !== '') {
    $pdoEdicion036 = getDBConnection();
    $stmtEdicion036 = $pdoEdicion036->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmtEdicion036->execute([':id' => $idEdicion036]);
    $filaEdicion036 = $stmtEdicion036->fetch(PDO::FETCH_ASSOC);
    if ($filaEdicion036 && !empty($filaEdicion036['datos_json'])) {
        $datosEdicion036 = json_decode($filaEdicion036['datos_json'], true) ?: [];
    }
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
    .card-formulario-principal { border-radius: 12px; border: none; box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08); overflow: hidden; background-color: #ffffff; }
    
    /* ENCABEZADO INSTITUCIONAL ESTÁNDAR */
    .form-header-custom {
        background-color: #0b2545;
        color: white;
        padding: 20px 25px;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }
    
    /* TÍTULOS DE SECCIÓN ESTÁNDAR */
    .section-title {
        background-color: #f1f5f9;
        color: #0b2545;
        padding: 10px 15px;
        font-size: 0.95rem;
        font-weight: 700;
        border-left: 5px solid #0b2545;
        border-radius: 6px;
        margin-top: 20px;
        margin-bottom: 15px;
    }

    /* TÍTULOS DE BLOQUES DE EVALUACIÓN */
    .block-title {
        background-color: #e2e8f0;
        color: #1e293b;
        padding: 8px 12px;
        font-size: 0.9rem;
        font-weight: 700;
        border-radius: 6px 6px 0 0;
        margin-top: 15px;
        border: 1px solid #cbd5e1;
        border-bottom: none;
    }

    .table-custom th {
        background-color: #f8fafc;
        color: #334155;
        font-size: 0.8rem;
        border-bottom: 2px solid #cbd5e1;
    }

    .table-custom td {
        vertical-align: middle;
        font-size: 0.8rem;
    }

    .legal-text {
        font-size: 0.7rem;
        color: #64748b;
    }

    /* CAMPOS COMPACTOS */
    .form-control-sm-custom, .form-select-sm-custom {
        font-size: 0.85rem;
        padding: 0.35rem 0.5rem;
    }
    .form-wrapper {
        max-width: 1200px; /* Ajusta según el ancho que tiene el FT-GSA-021 */
        margin: 30px auto;  /* Centra el contenedor horizontalmente y da espacio arriba/abajo */
        padding: 0 20px;    /* Espaciado lateral interno para dispositivos móviles */
    }
</style>

<div class="container-fluid px-3 my-3" style="max-width: 1000px">
    <!-- BOTÓN SUPERIOR: Volver al Panel de Formatos -->
    <div class="mb-3">
        <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
        </a>
    </div>

    <div class="card card-formulario-principal shadow" id="modulo-form-ft-gsa-036">
        
        <!-- ENCABEZADO LIMPIO ESTANDARIZADO -->
        <div class="form-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="m-0 fw-bold"><i class="fa-solid fa-utensils me-2"></i>FT-GSA-036: Acta de Inspección Sanitaria con Enfoque de Riesgo</h4>
                <p class="m-0 small text-light opacity-75">Para Expendios de Alimentos y Bebidas - Alcaldía de El Carmen de Viboral</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-light text-dark px-3 py-2 fw-bold" style="color: #0b2545 !important;">Alcaldía de El Carmen de Viboral</span>
            </div>
        </div>

        <div class="card-body p-3 p-md-4">
            <form id="form-ft-gsa-036" data-edicion="<?= htmlspecialchars(json_encode($datosEdicion036, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>" novalidate>
                <input type="hidden" name="formato" value="036">
                <input type="hidden" name="id" value="<?= htmlspecialchars($idEdicion036, ENT_QUOTES, 'UTF-8') ?>">
                
                <!-- DATOS BÁSICOS DEL ACTA (COMPACTO) -->
                <h5 class="section-title"><i class="fa-solid fa-file-lines me-2"></i>Datos Principales de la Visita</h5>
                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Ciudad *</label>
                        <input type="text" class="form-control form-control-sm" name="ciudad" value="El Carmen de Viboral" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Fecha de Visita *</label>
                        <input type="date" class="form-control form-control-sm" name="fecha_visita" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Acta N° *</label>
                        <input type="text" class="form-control form-control-sm bg-light fw-bold text-primary" name="numero_acta" required placeholder="Ej: EXP-2026-001">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Entidad Territorial de Salud</label>
                        <input type="text" class="form-control form-control-sm" name="entidad_territorial" value="Dirección Local de Salud">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold mb-1">Tipo de Establecimiento *</label>
                        <div class="d-flex flex-wrap gap-3 align-items-center bg-light p-2 rounded border">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="radio" name="tipo_establecimiento" id="tipo_expendio_1" value="Expendio" checked>
                                <label class="form-check-label small" for="tipo_expendio_1">Expendio</label>
                            </div>
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="radio" name="tipo_establecimiento" id="tipo_expendio_2" value="Expendio con operaciones de porcionado, troceado, acondicionamiento">
                                <label class="form-check-label small" for="tipo_expendio_2">Expendio con operaciones de porcionado, troceado, acondicionamiento</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- IDENTIFICACIÓN DEL ESTABLECIMIENTO (COMPACTO) -->
                <h5 class="section-title"><i class="fa-solid fa-store me-2"></i>Identificación del Establecimiento</h5>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Razón Social</label>
                        <input type="text" class="form-control form-control-sm" name="razon_social" placeholder="Razón social de la empresa">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Cédula / NIT *</label>
                        <input type="text" class="form-control form-control-sm" name="nit_cedula" required placeholder="Ej: 900123456-1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Nombre Comercial *</label>
                        <input type="text" class="form-control form-control-sm" name="nombre_comercial" required placeholder="Nombre del establecimiento">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Número de Inscripción *</label>
                        <input type="text" class="form-control form-control-sm" name="numero_inscripcion" required placeholder="N° Registro">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Matrícula Mercantil</label>
                        <input type="text" class="form-control form-control-sm" name="matricula_mercantil" placeholder="N° Matrícula">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Dirección *</label>
                        <input type="text" class="form-control form-control-sm" name="direccion" required placeholder="Carrera/Calle #">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Departamento</label>
                        <input type="text" class="form-control form-control-sm" name="departamento" value="Antioquia">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Municipio</label>
                        <input type="text" class="form-control form-control-sm" name="municipio" value="El Carmen de Viboral">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Barrio / Vereda / Sector</label>
                        <input type="text" class="form-control form-control-sm" name="nombre_sector" placeholder="Especifique ubicación">
                    </div>
                    
                    <!-- SECTOR / UBICACIÓN -->
                    <div class="col-12">
                        <label class="form-label small fw-bold mb-1">Zona / Sector de Ubicación</label>
                        <div class="bg-light p-2 rounded border d-flex flex-wrap gap-3">
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="Barrio" id="sec_barrio"><label class="form-check-label small" for="sec_barrio">Barrio</label></div>
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="Vereda" id="sec_vereda"><label class="form-check-label small" for="sec_vereda">Vereda</label></div>
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="Comuna" id="sec_comuna"><label class="form-check-label small" for="sec_comuna">Comuna</label></div>
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="Localidad" id="sec_localidad"><label class="form-check-label small" for="sec_localidad">Localidad</label></div>
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="Corregimiento" id="sec_corregimiento"><label class="form-check-label small" for="sec_corregimiento">Corregimiento</label></div>
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="Caserio" id="sec_caserio"><label class="form-check-label small" for="sec_caserio">Caserío</label></div>
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="UPZ" id="sec_upz"><label class="form-check-label small" for="sec_upz">UPZ</label></div>
                            <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="sector_ubicacion[]" value="Otro" id="sec_otro"><label class="form-check-label small" for="sec_otro">Otro</label></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Teléfono(s)</label>
                        <input type="tel" class="form-control form-control-sm" name="sitio_telefono" placeholder="Ej: 6045551234">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Correo Electrónico</label>
                        <input type="email" class="form-control form-control-sm" name="sitio_email" placeholder="contacto@establecimiento.com">
                    </div>

                    <!-- PROPIETARIO Y REPRESENTANTE LEGAL -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Nombre del Propietario</label>
                        <input type="text" class="form-control form-control-sm" name="propietario" placeholder="Nombre completo">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Tipo Doc. Prop.</label>
                        <select class="form-select form-select-sm" name="propietario_tipo_doc">
                            <option value="C.C.">C.C.</option>
                            <option value="C.E.">C.E.</option>
                            <option value="NIT">NIT</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">N° Doc. Prop.</label>
                        <input type="text" class="form-control form-control-sm" name="propietario_num_doc" placeholder="Número">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Nombre del Representante Legal *</label>
                        <input type="text" class="form-control form-control-sm" name="representante_legal" placeholder="Nombre completo">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Tipo Doc. Rep.</label>
                        <select class="form-select form-select-sm" name="rep_legal_tipo_doc">
                            <option value="C.C.">C.C.</option>
                            <option value="C.E.">C.E.</option>
                            <option value="NIT">NIT</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">N° Doc. Rep. *</label>
                        <input type="text" class="form-control form-control-sm" name="rep_legal_num_doc" placeholder="Número">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Dirección de Notificación *</label>
                        <input type="text" class="form-control form-control-sm" name="direccion_notificacion" placeholder="Dirección para notificaciones">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Depto. Notificación</label>
                        <input type="text" class="form-control form-control-sm" name="depto_notificacion" value="Antioquia">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold mb-1">Municipio Notificación</label>
                        <input type="text" class="form-control form-control-sm" name="municipio_notificacion" value="El Carmen de Viboral">
                    </div>

                    <div class="col-md-8">
                        <label class="form-label small fw-bold mb-1">Horario y Día de Funcionamiento *</label>
                        <input type="text" class="form-control form-control-sm" name="horario_funcionamiento" placeholder="Ej: Lunes a Sábado 8:00 a.m. a 6:00 p.m.">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Número de Trabajadores *</label>
                        <input type="number" class="form-control form-control-sm" name="numero_trabajadores" required placeholder="Ej: 3">
                    </div>
                </div>

                <!-- ANTECEDENTES Y MOTIVO DE VISITA -->
                <h5 class="section-title"><i class="fa-solid fa-clipboard-question me-2"></i>Concepto Anterior y Motivo de Visita</h5>
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Concepto Sanitario Última Visita</label>
                        <select class="form-select form-select-sm" name="concepto_ultima_inspeccion">
                            <option value="FAVORABLE">FAVORABLE</option>
                            <option value="FAVORABLE CON REQUERIMIENTOS">FAVORABLE CON REQUERIMIENTOS</option>
                            <option value="DESFAVORABLE">DESFAVORABLE</option>
                            <option value="PRIMERA VISITA">PRIMERA VISITA / NO APLICA</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Fecha Última Inspección</label>
                        <input type="date" class="form-control form-control-sm" name="fecha_ultima_inspeccion">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">% Cumplimiento Anterior</label>
                        <input type="number" step="0.1" class="form-control form-control-sm" name="porcentaje_cumplimiento_anterior" placeholder="Ej: 85.5">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold mb-1">Motivo de la Visita</label>
                        <div class="bg-light p-2 rounded border">
                            <div class="row g-1">
                                <div class="col-md-4"><div class="form-check mb-0"><input class="form-check-input" type="radio" name="motivo_visita" value="Programación" id="mot_prog" checked><label class="form-check-label small" for="mot_prog">Programación</label></div></div>
                                <div class="col-md-4"><div class="form-check mb-0"><input class="form-check-input" type="radio" name="motivo_visita" value="Solicitud del Interesado" id="mot_sol"><label class="form-check-label small" for="mot_sol">Solicitud del Interesado</label></div></div>
                                <div class="col-md-4"><div class="form-check mb-0"><input class="form-check-input" type="radio" name="motivo_visita" value="Peticiones, Quejas y Reclamos" id="mot_pqr"><label class="form-check-label small" for="mot_pqr">Peticiones, Quejas y Reclamos</label></div></div>
                                <div class="col-md-4"><div class="form-check mb-0"><input class="form-check-input" type="radio" name="motivo_visita" value="Evento de Interés en Salud Pública" id="mot_esp"><label class="form-check-label small" for="mot_esp">Evento de Interés en Salud Pública</label></div></div>
                                <div class="col-md-4"><div class="form-check mb-0"><input class="form-check-input" type="radio" name="motivo_visita" value="Solicitud Oficial" id="mot_oficial"><label class="form-check-label small" for="mot_oficial">Solicitud Oficial</label></div></div>
                                <div class="col-md-4"><div class="form-check mb-0"><input class="form-check-input" type="radio" name="motivo_visita" value="Otro" id="mot_otro"><label class="form-check-label small" for="mot_otro">Otro</label></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- I. CONDICIONES SANITARIAS (BLOQUES 1 AL 6) -->
                <!-- ========================================== -->
                <h5 class="section-title"><i class="fa-solid fa-list-check me-2"></i>I. Condiciones Sanitarias de Instalaciones y Proceso</h5>
                <p class="text-muted small">Leyenda de Calificación: <strong>A</strong> = Aceptable, <strong>AR</strong> = Aceptable con Requerimiento, <strong>I</strong> = Inaceptable, <strong>NA</strong> = No Aplica.</p>

                <!-- BLOQUE 1: EDIFICACIÓN E INSTALACIONES (10%) -->
                <div class="block-title">1. EDIFICACIÓN E INSTALACIONES (10%)</div>
                <div class="card mb-3 border border-secondary rounded-bottom shadow-sm bloque-evaluacion" data-bloque="1">
                    <div class="table-responsive mb-0">
                        <table class="table table-custom align-middle mb-0">
                            <thead class="table-custom">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 45%;">Aspecto Evaluado y Norma</th>
                                    <th style="width: 15%;">Calificación</th>
                                    <th style="width: 35%;">Hallazgos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-center">1.1</td>
                                    <td><strong>Localización y construcción</strong><br><span class="legal-text">(Res. 2674/2013, Art. 6, Num. 1.1-1.3, 2.1, 2.4, 2.6, 2.7. Art 31 Num 1, 2)</span></td>
                                    <td>
                                        <select name="item[1.1]" class="form-select form-select-sm select-calificacion" data-bloque="1">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[1.1]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">1.2</td>
                                    <td><strong>Condiciones de pisos, paredes y drenajes</strong><br><span class="legal-text">(Res. 2674/2013, Art. 7, Num 1: 1.1-1.4, Num 2: 2.1-2.2)</span></td>
                                    <td>
                                        <select name="item[1.2]" class="form-select form-select-sm select-calificacion" data-bloque="1">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[1.2]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">1.3</td>
                                    <td><strong>Techos, puertas, iluminación y ventilación</strong><br><span class="legal-text">(Res. 2674/2013, Art. 7, Num. 3, 4, 5, 7, 8)</span></td>
                                    <td>
                                        <select name="item[1.3]" class="form-select form-select-sm select-calificacion" data-bloque="1">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[1.3]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">1.4</td>
                                    <td><strong>Instalaciones sanitarias</strong><br><span class="legal-text">(Res. 2674/2013, Art. 6, Num. 6.1, 6.2, 6.3, 6.4)</span></td>
                                    <td>
                                        <select name="item[1.4]" class="form-select form-select-sm select-calificacion" data-bloque="1">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[1.4]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">1.5</td>
                                    <td><strong>Áreas de exhibición y venta</strong><br><span class="legal-text">(Res. 2674 de 2013 Art. 6, Num. 2.3; 2.5)</span></td>
                                    <td>
                                        <select name="item[1.5]" class="form-select form-select-sm select-calificacion" data-bloque="1">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[1.5]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-light p-2 border-top d-flex flex-wrap justify-content-between align-items-center">
                        <div class="fw-bold text-dark px-2 small">Calificación del Bloque (10%):</div>
                        <div class="d-flex align-items-center gap-3 pe-2 small">
                            <span class="fw-bold text-success">A: <span id="count-A-1">0</span></span>
                            <span class="fw-bold text-warning">AR: <span id="count-AR-1">0</span></span>
                            <span class="fw-bold text-danger">I: <span id="count-I-1">0</span></span>
                            <span class="border-start ps-3 fw-bold text-primary">Cumplimiento: <span id="pct-bloque-1">0.0%</span></span>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE 2: EQUIPOS Y UTENSILIOS (12%) -->
                <div class="block-title">2. EQUIPOS Y UTENSILIOS (12%)</div>
                <div class="card mb-3 border border-secondary rounded-bottom shadow-sm bloque-evaluacion" data-bloque="2">
                    <div class="table-responsive mb-0">
                        <table class="table table-custom align-middle mb-0">
                            <thead class="table-custom">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 45%;">Aspecto Evaluado y Norma</th>
                                    <th style="width: 15%;">Calificación</th>
                                    <th style="width: 35%;">Hallazgos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-center">2.1</td>
                                    <td><strong>Capacidad, diseño y funcionamiento de equipos y utensilios</strong><br><span class="legal-text">(Res. 2674/2013 Art. 8, 10, 18)</span></td>
                                    <td>
                                        <select name="item[2.1]" class="form-select form-select-sm select-calificacion" data-bloque="2">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[2.1]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">2.2</td>
                                    <td><strong>Superficies de contacto con el alimento</strong><br><span class="legal-text">(Res. 2674/2013 Art. 8, 9, 34, 35)</span></td>
                                    <td>
                                        <select name="item[2.2]" class="form-select form-select-sm select-calificacion" data-bloque="2">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[2.2]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-light p-2 border-top d-flex flex-wrap justify-content-between align-items-center">
                        <div class="fw-bold text-dark px-2 small">Calificación del Bloque (12%):</div>
                        <div class="d-flex align-items-center gap-3 pe-2 small">
                            <span class="fw-bold text-success">A: <span id="count-A-2">0</span></span>
                            <span class="fw-bold text-warning">AR: <span id="count-AR-2">0</span></span>
                            <span class="fw-bold text-danger">I: <span id="count-I-2">0</span></span>
                            <span class="border-start ps-3 fw-bold text-primary">Cumplimiento: <span id="pct-bloque-2">0.0%</span></span>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE 3: PERSONAL MANIPULADOR DE ALIMENTOS (20%) -->
                <div class="block-title">3. PERSONAL MANIPULADOR DE ALIMENTOS (20%)</div>
                <div class="card mb-3 border border-secondary rounded-bottom shadow-sm bloque-evaluacion" data-bloque="3">
                    <div class="table-responsive mb-0">
                        <table class="table table-custom align-middle mb-0">
                            <thead class="table-custom">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 45%;">Aspecto Evaluado y Norma</th>
                                    <th style="width: 15%;">Calificación</th>
                                    <th style="width: 35%;">Hallazgos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-center">3.1</td>
                                    <td><strong>Estado de salud aparente (signos/lesiones)</strong><br><span class="legal-text">(Res. 2674/2013 Art. 11, 14)</span></td>
                                    <td>
                                        <select name="item[3.1]" class="form-select form-select-sm select-calificacion" data-bloque="3">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[3.1]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">3.2</td>
                                    <td><strong>Reconocimiento médico</strong><br><span class="legal-text">(Res. 2674 de 2013, Art. 11)</span></td>
                                    <td>
                                        <select name="item[3.2]" class="form-select form-select-sm select-calificacion" data-bloque="3">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[3.2]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">3.3</td>
                                    <td><strong>Prácticas higiénicas y dotación</strong><br><span class="legal-text">(Res. 2674/2013 Art. 14, 31, 35)</span></td>
                                    <td>
                                        <select name="item[3.3]" class="form-select form-select-sm select-calificacion" data-bloque="3">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[3.3]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">3.4</td>
                                    <td><strong>Capacitación en manipulación higiénica de alimentos</strong><br><span class="legal-text">(Res. 2674 de 2013 Art. 12; 14)</span></td>
                                    <td>
                                        <select name="item[3.4]" class="form-select form-select-sm select-calificacion" data-bloque="3">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[3.4]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-light p-2 border-top d-flex flex-wrap justify-content-between align-items-center">
                        <div class="fw-bold text-dark px-2 small">Calificación del Bloque (20%):</div>
                        <div class="d-flex align-items-center gap-3 pe-2 small">
                            <span class="fw-bold text-success">A: <span id="count-A-3">0</span></span>
                            <span class="fw-bold text-warning">AR: <span id="count-AR-3">0</span></span>
                            <span class="fw-bold text-danger">I: <span id="count-I-3">0</span></span>
                            <span class="border-start ps-3 fw-bold text-primary">Cumplimiento: <span id="pct-bloque-3">0.0%</span></span>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE 4: SANEAMIENTO (28%) -->
                <div class="block-title">4. SANEAMIENTO (28%)</div>
                <div class="card mb-3 border border-secondary rounded-bottom shadow-sm bloque-evaluacion" data-bloque="4">
                    <div class="table-responsive mb-0">
                        <table class="table table-custom align-middle mb-0">
                            <thead class="table-custom">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 45%;">Aspecto Evaluado y Norma</th>
                                    <th style="width: 15%;">Calificación</th>
                                    <th style="width: 35%;">Hallazgos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-center">4.1</td>
                                    <td><strong>Suministro y calidad de agua potable</strong><br><span class="legal-text">(Dec. 1575/2007, Res. 2674/2013, Res. 2115/2007)</span></td>
                                    <td>
                                        <select name="item[4.1]" class="form-select form-select-sm select-calificacion" data-bloque="4">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[4.1]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">4.2</td>
                                    <td><strong>Residuos líquidos</strong><br><span class="legal-text">(Res. 2674/2013 Art. 6 Num. 4)</span></td>
                                    <td>
                                        <select name="item[4.2]" class="form-select form-select-sm select-calificacion" data-bloque="4">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[4.2]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">4.3</td>
                                    <td><strong>Residuos sólidos</strong><br><span class="legal-text">(Res. 2674/2013 Art. 6 Num. 5.1, 5.2 y 5.3)</span></td>
                                    <td>
                                        <select name="item[4.3]" class="form-select form-select-sm select-calificacion" data-bloque="4">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[4.3]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">4.4</td>
                                    <td><strong>Control integral de plagas</strong><br><span class="legal-text">(Res. 2674/2013 Art. 26 Num. 3)</span></td>
                                    <td>
                                        <select name="item[4.4]" class="form-select form-select-sm select-calificacion" data-bloque="4">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[4.4]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">4.5</td>
                                    <td><strong>Limpieza y desinfección de áreas, equipos y utensilios</strong><br><span class="legal-text">(Res. 2674/2013 Art. 6 Num. 6.5; Art. 26 Num. 1)</span></td>
                                    <td>
                                        <select name="item[4.5]" class="form-select form-select-sm select-calificacion" data-bloque="4">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[4.5]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">4.6</td>
                                    <td><strong>Soportes documentales de saneamiento</strong><br><span class="legal-text">(Dec. 1575/2007 Art. 10, Res. 2674/2013 Art. 26)</span></td>
                                    <td>
                                        <select name="item[4.6]" class="form-select form-select-sm select-calificacion" data-bloque="4">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[4.6]" class="form-control form-control-sm" rows="1"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-light p-2 border-top d-flex flex-wrap justify-content-between align-items-center">
                        <div class="fw-bold text-dark px-2 small">Calificación del Bloque (28%):</div>
                        <div class="d-flex align-items-center gap-3 pe-2 small">
                            <span class="fw-bold text-success">A: <span id="count-A-4">0</span></span>
                            <span class="fw-bold text-warning">AR: <span id="count-AR-4">0</span></span>
                            <span class="fw-bold text-danger">I: <span id="count-I-4">0</span></span>
                            <span class="border-start ps-3 fw-bold text-primary">Cumplimiento: <span id="pct-bloque-4">0.0%</span></span>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE 5: ALMACENAMIENTO Y COMERCIALIZACIÓN (25%) -->
                <div class="block-title">5. ALMACENAMIENTO Y COMERCIALIZACIÓN (25%)</div>
                <div class="card mb-3 border border-secondary rounded-bottom shadow-sm bloque-evaluacion" data-bloque="5">
                    <div class="table-responsive mb-0">
                        <table class="table table-custom align-middle mb-0">
                            <thead class="table-custom">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 45%;">Aspecto Evaluado y Norma</th>
                                    <th style="width: 15%;">Calificación</th>
                                    <th style="width: 35%;">Hallazgos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-center">5.1</td>
                                    <td><strong>Condiciones de almacenamiento</strong><br><span class="legal-text">(Res. 2674/2013 Art. 27, 28, 31)</span></td>
                                    <td>
                                        <select name="item[5.1]" class="form-select form-select-sm select-calificacion" data-bloque="5">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[5.1]" class="form-control form-control-sm" rows="2"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">5.2</td>
                                    <td><strong>Manejo y conservación de productos refrigerados o congelados</strong><br><span class="legal-text">(Ley 9/1979, Res. 2674/2013)</span></td>
                                    <td>
                                        <select name="item[5.2]" class="form-select form-select-sm select-calificacion" data-bloque="5">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[5.2]" class="form-control form-control-sm" rows="3"></textarea></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-center">5.3</td>
                                    <td><strong>Manejo de productos que se expenden a temperatura ambiente</strong><br><span class="legal-text">(Res. 2674/2013 Art. 27, 28, 31, 35)</span></td>
                                    <td>
                                        <select name="item[5.3]" class="form-select form-select-sm select-calificacion" data-bloque="5">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[5.3]" class="form-control form-control-sm" rows="2"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-light p-2 border-top d-flex flex-wrap justify-content-between align-items-center">
                        <div class="fw-bold text-dark px-2 small">Calificación del Bloque (25%):</div>
                        <div class="d-flex align-items-center gap-3 pe-2 small">
                            <span class="fw-bold text-success">A: <span id="count-A-5">0</span></span>
                            <span class="fw-bold text-warning">AR: <span id="count-AR-5">0</span></span>
                            <span class="fw-bold text-danger">I: <span id="count-I-5">0</span></span>
                            <span class="border-start ps-3 fw-bold text-primary">Cumplimiento: <span id="pct-bloque-5">0.0%</span></span>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE 6: REQUISITOS LEGALES (5%) -->
                <div class="block-title">6. REQUISITOS LEGALES (5%)</div>
                <div class="card mb-4 border border-secondary rounded-bottom shadow-sm bloque-evaluacion" data-bloque="6">
                    <div class="table-responsive mb-0">
                        <table class="table table-custom align-middle mb-0">
                            <thead class="table-custom">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 45%;">Aspecto Evaluado y Norma</th>
                                    <th style="width: 15%;">Calificación</th>
                                    <th style="width: 35%;">Hallazgos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-center">6.1</td>
                                    <td><strong>Requisitos legales</strong><br><span class="legal-text">(Dec. 561/1984, Res. 2674/2013, Res. 5109/2005)</span></td>
                                    <td>
                                        <select name="item[6.1]" class="form-select form-select-sm select-calificacion" data-bloque="6">
                                            <option value="">-- Seleccione --</option>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Aceptable c/Req)</option>
                                            <option value="I">I (Inaceptable)</option>
                                            <option value="NA">NA (No Aplica)</option>
                                        </select>
                                    </td>
                                    <td><textarea name="hallazgos[6.1]" class="form-control form-control-sm" rows="2"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-light p-2 border-top d-flex flex-wrap justify-content-between align-items-center">
                        <div class="fw-bold text-dark px-2 small">Calificación del Bloque (5%):</div>
                        <div class="d-flex align-items-center gap-3 pe-2 small">
                            <span class="fw-bold text-success">A: <span id="count-A-6">0</span></span>
                            <span class="fw-bold text-warning">AR: <span id="count-AR-6">0</span></span>
                            <span class="fw-bold text-danger">I: <span id="count-I-6">0</span></span>
                            <span class="border-start ps-3 fw-bold text-primary">Cumplimiento: <span id="pct-bloque-6">0.0%</span></span>
                        </div>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- II. CONCEPTO SANITARIO FINAL               -->
                <!-- ========================================== -->
                <h5 class="section-title"><i class="fa-solid fa-circle-check me-2"></i>II. Concepto Sanitario</h5>
                <div class="card p-3 bg-light shadow-sm mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Porcentaje de Cumplimiento Global:</label>
                            <input type="text" class="form-control fw-bold text-primary" id="inputPorcentajeGlobal" name="porcentaje_cumplimiento" value="0.0%" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Concepto Sanitario Final Emitido:</label>
                            <select class="form-select fw-bold" id="selectConceptoSanitario" name="concepto_sanitario">
                                <option value="FAVORABLE">FAVORABLE (90 - 100%)</option>
                                <option value="FAVORABLE CON REQUERIMIENTOS">FAVORABLE CON REQUERIMIENTOS (60 - 89.9%)</option>
                                <option value="DESFAVORABLE">DESFAVORABLE (&lt; 59.9%)</option>
                            </select>
                        </div>
                    </div>
                    <div class="alert alert-warning mt-3 mb-0 small">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> <strong>Nota Importante:</strong> En caso de que uno o más aspectos evaluados sean calificados como Inaceptable (I), el concepto sanitario será <strong>DESFAVORABLE</strong> independiente del porcentaje.
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- III. MUESTRAS, REQUERIMIENTOS Y MEDIDAS    -->
                <!-- ========================================== -->
                <h5 class="section-title"><i class="fa-solid fa-vials me-2"></i>III. Relación de las Muestras Tomadas</h5>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Número Total de Muestras Tomadas</label>
                        <input type="number" class="form-control form-control-sm" name="total_muestras_tomadas" placeholder="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Número del Acta de Toma de Muestras</label>
                        <input type="text" class="form-control form-control-sm" name="numero_acta_muestras" placeholder="N° de acta correspondiente">
                    </div>
                </div>

                <h5 class="section-title"><i class="fa-solid fa-file-pen me-2"></i>IV. Requerimientos Sanitarios</h5>
                <div class="mb-3">
                    <textarea class="form-control form-control-sm" name="requerimientos_sanitarios" rows="2" placeholder="Especificar requerimientos o plazos fijados..."></textarea>
                </div>

                <h5 class="section-title"><i class="fa-solid fa-shield-halved me-2"></i>V. Aplicación de Medida Sanitaria de Seguridad</h5>
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold d-block">¿Aplica Medida?</label>
                        <div class="d-flex gap-3">
                            <div class="form-check"><input class="form-check-input" type="radio" name="aplica_medida_sanitaria" id="medida_si_ft036" value="Si"><label class="form-check-label small fw-bold" for="medida_si_ft036">Sí</label></div>
                            <div class="form-check"><input class="form-check-input" type="radio" name="aplica_medida_sanitaria" id="medida_no_ft036" value="No" checked><label class="form-check-label small fw-bold" for="medida_no_ft036">No</label></div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label small fw-bold">¿Cuál?</label>
                        <input type="text" class="form-control form-control-sm" name="cual_medida_sanitaria" placeholder="Describir medida sanitaria en caso de aplicar">
                    </div>
                </div>

                <h5 class="section-title"><i class="fa-solid fa-comments me-2"></i>VI. Observaciones</h5>
                <div class="row g-2 mb-3">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Por parte de la autoridad sanitaria:</label>
                        <textarea class="form-control form-control-sm mb-2" name="observaciones_autoridad" rows="2" placeholder="Observaciones de la autoridad..."></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Por parte del establecimiento:</label>
                        <textarea class="form-control form-control-sm" name="observaciones_establecimiento" rows="2" placeholder="Observaciones o descargos del establecimiento..."></textarea>
                    </div>
                </div>

                <h5 class="section-title"><i class="fa-solid fa-bell me-2"></i>VII. Notificación del Acta</h5>
                <div class="p-3 bg-light rounded border mb-3">
                    <p class="mb-2 text-dark small">Para constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita.</p>
                    <div class="row g-2 align-items-center">
                        <div class="col-auto"><span class="fw-semibold small">hoy a los</span></div>
                        <div class="col-md-2"><input type="number" class="form-control form-control-sm" name="notificacion_dia" placeholder="Día" required></div>
                        <div class="col-auto"><span class="fw-semibold small">días del mes de</span></div>
                        <div class="col-md-2"><input type="text" class="form-control form-control-sm" name="notificacion_mes" placeholder="Mes" required></div>
                        <div class="col-auto"><span class="fw-semibold small">del año</span></div>
                        <div class="col-md-2"><input type="text" class="form-control form-control-sm" name="notificacion_anio" value="2026" required></div>
                        <div class="col-auto"><span class="fw-semibold small">en</span></div>
                        <div class="col-md-3"><input type="text" class="form-control form-control-sm" name="notificacion_ciudad" value="El Carmen de Viboral" required></div>
                    </div>
                </div>

                <!-- FIRMAS DE LOS INTERVINIENTES -->
                <h5 class="section-title"><i class="fa-solid fa-signature me-2"></i>Firmas de los Intervinientes</h5>
                
                <div class="card mb-3 border-0 shadow-sm bg-light p-3">
                    <h6 class="fw-bold text-primary mb-3 small"><i class="fa-solid fa-user-shield me-2"></i>Por Parte de los Funcionarios que Realizan la Visita</h6>
                    <div class="row g-3">
                        <div class="col-md-6 border-end pe-md-3">
                            <p class="fw-semibold text-muted small mb-2">Funcionario 1</p>
                            <div class="mb-1"><label class="form-label small">Nombre</label><input type="text" class="form-control form-control-sm" name="func1_nombre"></div>
                            <div class="mb-1"><label class="form-label small">Cédula</label><input type="text" class="form-control form-control-sm" name="func1_cedula"></div>
                            <div class="mb-1"><label class="form-label small">Cargo</label><input type="text" class="form-control form-control-sm" name="func1_cargo" value="Técnico de Saneamiento / Inspector"></div>
                            <div class="mb-1"><label class="form-label small">Institución</label><input type="text" class="form-control form-control-sm" name="func1_institucion" value="Alcaldía de El Carmen de Viboral"></div>
                            <div class="text-center mt-2">
                                <label class="fw-bold small text-primary d-block mb-1">Firma Digital Funcionario 1</label>
                                <canvas id="canvas-firma-func1-ft036" class="bg-white border rounded shadow-inner" style="width: 100%; height: 100px; cursor: crosshair;"></canvas>
                                <input type="hidden" name="firma_func1" id="input-firma-func1-ft036">
                                <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" onclick="limpiarCanvas('canvas-firma-func1-ft036')">Limpiar</button>
                            </div>
                        </div>
                        <div class="col-md-6 ps-md-3">
                            <p class="fw-semibold text-muted small mb-2">Funcionario 2 (Opcional)</p>
                            <div class="mb-1"><label class="form-label small">Nombre</label><input type="text" class="form-control form-control-sm" name="func2_nombre"></div>
                            <div class="mb-1"><label class="form-label small">Cédula</label><input type="text" class="form-control form-control-sm" name="func2_cedula"></div>
                            <div class="mb-1"><label class="form-label small">Cargo</label><input type="text" class="form-control form-control-sm" name="func2_cargo"></div>
                            <div class="mb-1"><label class="form-label small">Institución</label><input type="text" class="form-control form-control-sm" name="func2_institucion" value="Alcaldía de El Carmen de Viboral"></div>
                            <div class="text-center mt-2">
                                <label class="fw-bold small text-primary d-block mb-1">Firma Digital Funcionario 2</label>
                                <canvas id="canvas-firma-func2-ft036" class="bg-white border rounded shadow-inner" style="width: 100%; height: 100px; cursor: crosshair;"></canvas>
                                <input type="hidden" name="firma_func2" id="input-firma-func2-ft036">
                                <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" onclick="limpiarCanvas('canvas-firma-func2-ft036')">Limpiar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3 border-0 shadow-sm bg-light p-3">
                    <h6 class="fw-bold text-success mb-3 small"><i class="fa-solid fa-store me-2"></i>Por Parte del Establecimiento</h6>
                    <div class="row g-3">
                        <div class="col-md-6 border-end pe-md-3">
                            <p class="fw-semibold text-muted small mb-2">Persona 1 (Propietario / Representante)</p>
                            <div class="mb-1"><label class="form-label small">Nombre</label><input type="text" class="form-control form-control-sm" name="estab1_nombre"></div>
                            <div class="mb-1"><label class="form-label small">Cédula</label><input type="text" class="form-control form-control-sm" name="estab1_cedula"></div>
                            <div class="mb-1"><label class="form-label small">Cargo / Calidad</label><input type="text" class="form-control form-control-sm" name="estab1_cargo" placeholder="Propietario / Administrador"></div>
                            <div class="text-center mt-2">
                                <label class="fw-bold small text-success d-block mb-1">Firma Digital Persona 1</label>
                                <canvas id="canvas-firma-estab1-ft036" class="bg-white border rounded shadow-inner" style="width: 100%; height: 100px; cursor: crosshair;"></canvas>
                                <input type="hidden" name="firma_estab1" id="input-firma-estab1-ft036">
                                <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" onclick="limpiarCanvas('canvas-firma-estab1-ft036')">Limpiar</button>
                            </div>
                        </div>
                        <div class="col-md-6 ps-md-3">
                            <p class="fw-semibold text-muted small mb-2">Persona 2 (Opcional)</p>
                            <div class="mb-1"><label class="form-label small">Nombre</label><input type="text" class="form-control form-control-sm" name="estab2_nombre"></div>
                            <div class="mb-1"><label class="form-label small">Cédula</label><input type="text" class="form-control form-control-sm" name="estab2_cedula"></div>
                            <div class="mb-1"><label class="form-label small">Cargo / Calidad</label><input type="text" class="form-control form-control-sm" name="estab2_cargo"></div>
                            <div class="text-center mt-2">
                                <label class="fw-bold small text-success d-block mb-1">Firma Digital Persona 2</label>
                                <canvas id="canvas-firma-estab2-ft036" class="bg-white border rounded shadow-inner" style="width: 100%; height: 100px; cursor: crosshair;"></canvas>
                                <input type="hidden" name="firma_estab2" id="input-firma-estab2-ft036">
                                <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" onclick="limpiarCanvas('canvas-firma-estab2-ft036')">Limpiar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
                <div class="card border-primary mb-3">
                    <div class="card-header bg-primary text-white fw-bold small py-2 d-flex align-items-center">
                        <i class="fas fa-camera me-2"></i> Evidencia Fotográfica de la Inspección
                    </div>
                    <div class="card-body p-3">
                        <div class="form-group mb-2">
                            <label for="input-foto-evidencia-ft036" class="form-label small fw-bold">Adjuntar o Tomar Foto:</label>
                            <input type="file" class="form-control form-control-sm" id="input-foto-evidencia-ft036" name="foto_evidencia" accept="image/*" capture="environment">
                        </div>
                        <div class="d-flex align-items-center mt-2">
                            <button type="button" id="btn-capturar-ubicacion-ft036" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-location-crosshairs me-1"></i>Vincular Coordenadas GPS
                            </button>
                            <span id="gps-status-ft036" class="ms-2 small text-muted"></span>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="foto_evidencia_b64" id="foto_evidencia_b64">
                <input type="hidden" name="latitud" id="latitud_ft036">
                <input type="hidden" name="longitud" id="longitud_ft036">

                <div class="text-end text-muted small mb-2">
                    <code>C: FT-GSA-036 V:1 F Marzo 2026</code>
                </div>

                <!-- BOTONES DE ACCIÓN -->
                <div class="col-12 text-end pt-2 border-top d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-success btn-sm shadow-sm btn-guardar-solo" data-formato="036">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Guardar Registro
                    </button>
                    <button type="button" class="btn btn-primary btn-sm shadow-sm btn-guardar-exportar" data-formato="036">
                        <i class="fa-solid fa-file-pdf me-2"></i>Exportar PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const ponderacionesBloquesFT036 = { 1: 10, 2: 12, 3: 20, 4: 28, 5: 25, 6: 5 };

function calcularTotalesYBloquesFT036() {
    let porcentajeGlobal = 0;
    for (let b = 1; b <= 6; b++) {
        const selects = document.querySelectorAll(`.select-calificacion[data-bloque="${b}"]`);
        let countA = 0, countAR = 0, countI = 0, totalItems = selects.length;
        selects.forEach(sel => {
            if (sel.value === 'A') countA++;
            else if (sel.value === 'AR') countAR++;
            else if (sel.value === 'I') countI++;
        });
        document.getElementById(`count-A-${b}`).textContent = countA;
        document.getElementById(`count-AR-${b}`).textContent = countAR;
        document.getElementById(`count-I-${b}`).textContent = countI;

        let puntajeBloque = 0;
        if (totalItems > 0) {
            let suma = (countA * 1.0) + (countAR * 0.5) + (countI * 0.0);
            puntajeBloque = (suma / totalItems) * ponderacionesBloquesFT036[b];
        }
        document.getElementById(`pct-bloque-${b}`).textContent = puntajeBloque.toFixed(1) + '%';
        porcentajeGlobal += puntajeBloque;
    }
    document.getElementById('inputPorcentajeGlobal').value = porcentajeGlobal.toFixed(1) + '%';
    const selectConcepto = document.getElementById('selectConceptoSanitario');
    if (selectConcepto) {
        if (porcentajeGlobal >= 90) selectConcepto.value = 'FAVORABLE';
        else if (porcentajeGlobal >= 60) selectConcepto.value = 'FAVORABLE CON REQUERIMIENTOS';
        else selectConcepto.value = 'DESFAVORABLE';
    }
}

function configurarCanvasFT036(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let dibujando = false;
    const obtenerPos = e => {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.clientX || (e.touches ? e.touches[0].clientX : 0);
        const clientY = e.clientY || (e.touches ? e.touches[0].clientY : 0);
        return { x: clientX - rect.left, y: clientY - rect.top };
    };
    canvas.addEventListener('mousedown', e => { dibujando = true; const p = obtenerPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
    canvas.addEventListener('mousemove', e => { if (!dibujando) return; const p = obtenerPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); });
    canvas.addEventListener('mouseup', () => dibujando = false);
    canvas.addEventListener('mouseleave', () => dibujando = false);
    canvas.addEventListener('touchstart', e => { dibujando = true; const p = obtenerPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); e.preventDefault(); });
    canvas.addEventListener('touchmove', e => { if (!dibujando) return; const p = obtenerPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); e.preventDefault(); });
    canvas.addEventListener('touchend', () => dibujando = false);
}

function limpiarCanvas(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    if (canvas) canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
}

async function guardarBorradorFT036(esExportacion = false) {
    const form = document.getElementById('form-ft-gsa-036');
    ['func1', 'func2', 'estab1', 'estab2'].forEach(f => {
        const c = document.getElementById(`canvas-firma-${f}-ft036`);
        if (c) document.getElementById(`input-firma-${f}-ft036`).value = c.toDataURL('image/png');
    });

    const formData = new FormData(form);
    const dataObj = {};
    formData.forEach((value, key) => {
        if (key.endsWith('[]')) {
            const cleanKey = key.replace('[]', '');
            if (!dataObj[cleanKey]) dataObj[cleanKey] = [];
            dataObj[cleanKey].push(value);
        } else if (key.includes('[') && key.includes(']')) {
            const mainKey = key.substring(0, key.indexOf('['));
            const subKey = key.substring(key.indexOf('[') + 1, key.indexOf(']'));
            if (!dataObj[mainKey]) dataObj[mainKey] = {};
            dataObj[mainKey][subKey] = value;
        } else {
            dataObj[key] = value;
        }
    });

    const payload = {
        id: dataObj.id || null,
        formato: 'ft-gsa-036',
        tipo_formato: 'ft-gsa-036',
        acta_numero: dataObj.numero_acta || ('EXP-' + new Date().toISOString().slice(0,10).replace(/-/g,'')),
        nombre_establecimiento: dataObj.nombre_comercial || 'Expendio de Alimentos',
        nombre_inspector: dataObj.func1_nombre || 'Inspector Sanitario',
        calificacion_total: dataObj.porcentaje_cumplimiento || '0%',
        fecha_visita: dataObj.fecha_visita || new Date().toISOString().split('T')[0],
        datos_json: JSON.stringify(dataObj)
    };

    try {
        const response = await fetch('../guardar_inspeccion_unificado.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const resultado = await response.json();
        if (resultado.success) {
            alert(esExportacion ? '¡Registro guardado! Exportando PDF...' : '¡Acta FT-GSA-036 guardada correctamente!');
            if (!esExportacion) window.location.href = '../OBSSanidad.php?modulo=home';
        } else {
            alert('Error al guardar: ' + (resultado.mensaje || 'Error desconocido'));
        }
    } catch (error) {
        console.error('Error de red al guardar:', error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    ['func1', 'func2', 'estab1', 'estab2'].forEach(f => configurarCanvasFT036(`canvas-firma-${f}-ft036`));
    document.querySelectorAll('.select-calificacion').forEach(sel => {
        sel.addEventListener('change', calcularTotalesYBloquesFT036);
    });
    calcularTotalesYBloquesFT036();
});
</script>
<script src="../assets/js/guardar-actas.js"></script>