<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-043.php
 * FORMATO: FT-GSA-043 - ACTA DE INSPECCIÃ“N SANITARIA CON ENFOQUE DE RIESGO PARA VEHÃCULOS TRANSPORTADORES DE CARNE Y/O PRODUCTOS CÃRNICOS COMESTIBLES
 * CÃ³digo: C: FT-GSA-043 V:1 F: Marzo 2026
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/codificacion_formatos.php';
$idEdicion043 = $_GET['id'] ?? '';
$datosEdicion043 = [];
if ($idEdicion043 !== '') {
    $pdoEdicion043 = getDBConnection();
    $stmtEdicion043 = $pdoEdicion043->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmtEdicion043->execute([':id' => $idEdicion043]);
    $filaEdicion043 = $stmtEdicion043->fetch(PDO::FETCH_ASSOC);
    if ($filaEdicion043 && !empty($filaEdicion043['datos_json'])) {
        $datosEdicion043 = json_decode($filaEdicion043['datos_json'], true) ?: [];
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FT-GSA-043 Â· VehÃ­culos transportadores de carne</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css">
    <style>
        .form-card-043 { background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 20px rgba(20,59,110,.08); }
        .form-header-043 { background:#143B6E; color:#fff; border-radius:16px 16px 0 0; padding:20px 25px; }
        .form-header-043 h3, .form-header-043 p { color:#fff !important; }
    </style>
</head>
<body>
<main class="container-fluid py-3">
    <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-2">â† Volver a formatos</a>
<div class="card form-card-043 my-2 shadow-sm" id="modulo-formulario-acta-043">
    
    <!-- ENCABEZADO OFICIAL -->
    <div class="form-header-043 text-center mb-4">
        <span class="badge bg-light text-dark mb-2 px-3 py-1 text-uppercase font-monospace shadow-sm">Formato Oficial FT-GSA-043</span>
        <h3 class="fw-bold mb-1">
            <i class="fa-solid fa-truck-meat me-2"></i>Acta de InspecciÃ³n Sanitaria con Enfoque de Riesgo para VehÃ­culos Transportadores de Carne y/o Productos CÃ¡rnicos Comestibles
        </h3>
        <p class="small mb-0">SecretarÃ­a de Salud y Desarrollo Social - AdministraciÃ³n Municipal de El Carmen de Viboral</p>
        <p class="small fw-semibold mb-0">CÃ³digo: FT-GSA-043 V: 1 | F: Marzo 2026</p>
    </div>

    <div class="card-body p-4">
    <form id="form-acta-gsa-043" action="../plantillas/plantilla_acta_043_pdf.php" method="POST" target="_blank" data-edicion="<?= htmlspecialchars(json_encode($datosEdicion043, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>" novalidate>
        <input type="hidden" name="formato" value="043">
        <input type="hidden" name="id" value="<?= htmlspecialchars($idEdicion043, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="nombre_establecimiento" id="nombre_establecimiento_043">
        <input type="hidden" name="establecimiento" id="establecimiento_043">
        <input type="hidden" name="fecha_visita" id="fecha_visita_043">
        <input type="hidden" name="acta_numero" id="acta_numero_043">
        <input type="hidden" name="inspector_nombre" id="inspector_nombre_043">
        
        <!-- DATOS GENERALES -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">
                InformaciÃ³n General de la Visita
            </h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark">Ciudad</label>
                    <input type="text" class="form-control shadow-sm" name="ciudad" value="El Carmen de Viboral" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark">Fecha (DÃ­a / Mes / AÃ±o)</label>
                    <input type="date" class="form-control shadow-sm" name="fecha_acta" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark">Acta NÂ°</label>
                    <input type="text" class="form-control shadow-sm" name="num_acta" placeholder="Ej: VEH-2026-001" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark">Entidad Territorial de Salud</label>
                    <input type="text" class="form-control shadow-sm" name="entidad_salud" value="DirecciÃ³n Local de Salud" required>
                </div>
            </div>
        </div>

        <!-- IDENTIFICACIÃ“N DEL VEHÃCULO -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-info ps-2">
                1. IdentificaciÃ³n del VehÃ­culo
            </h5>
            <div class="alert alert-secondary py-1 px-3 small mb-3">
                <i class="fa-solid fa-asterisk text-danger me-1"></i> Campos obligatorios segÃºn formato oficial.
            </div>

            <!-- PROPIETARIO Y CONDUCTOR -->
            <div class="p-3 bg-light rounded border mb-3">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">* Nombre del Propietario</label>
                        <input type="text" class="form-control shadow-sm" name="propietario_nombre" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold text-dark">* Tipo Doc.</label>
                        <select class="form-select shadow-sm" name="propietario_tipo_doc" required>
                            <option value="C.C." selected>C.C.</option>
                            <option value="C.E.">C.E.</option>
                            <option value="NIT">NIT</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">* NÃºmero de Documento</label>
                        <input type="text" class="form-control shadow-sm" name="propietario_num_doc" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">TelÃ©fono</label>
                        <input type="tel" class="form-control shadow-sm" name="propietario_telefono">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold text-dark">Correo ElectrÃ³nico</label>
                        <input type="email" class="form-control shadow-sm" name="propietario_email">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">* DirecciÃ³n Domicilio</label>
                        <input type="text" class="form-control shadow-sm" name="propietario_direccion" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-dark">* Municipio Domicilio</label>
                        <input type="text" class="form-control shadow-sm" name="propietario_municipio" value="El Carmen de Viboral" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-dark">* Departamento Domicilio</label>
                        <input type="text" class="form-control shadow-sm" name="propietario_depto" value="Antioquia" required>
                    </div>

                    <hr class="my-2 text-muted">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">* Nombre del Conductor</label>
                        <input type="text" class="form-control shadow-sm" name="conductor_nombre" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold text-dark">* Tipo Doc.</label>
                        <select class="form-select shadow-sm" name="conductor_tipo_doc" required>
                            <option value="C.C." selected>C.C.</option>
                            <option value="C.E.">C.E.</option>
                            <option value="NIT">NIT</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">* NÃºmero de Documento</label>
                        <input type="text" class="form-control shadow-sm" name="conductor_num_doc" required>
                    </div>
                </div>
            </div>

            <!-- CARACTERÃSTICAS DEL VEHÃCULO -->
            <div class="p-3 bg-light rounded border">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">* Placa del Transporte</label>
                        <input type="text" class="form-control shadow-sm text-uppercase" name="vehiculo_placa" placeholder="Ej: AAA123" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">* NÃºmero de InscripciÃ³n</label>
                        <input type="text" class="form-control shadow-sm" name="vehiculo_num_inscripcion" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">* Unidad de Transporte</label>
                        <select class="form-select shadow-sm" name="vehiculo_unidad_tipo" required>
                            <option value="TIPO FURGON" selected>TIPO FURGÃ“N</option>
                            <option value="TIPO REMOLQUE">TIPO REMOLQUE</option>
                            <option value="TIPO SEMIREMOLQUE">TIPO SEMIREMOLQUE</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Placa del Remolque o Semiremolque</label>
                        <input type="text" class="form-control shadow-sm text-uppercase" name="vehiculo_placa_remolque">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Cuenta con AutorizaciÃ³n Sanitaria de Transporte</label>
                        <select class="form-select shadow-sm" name="vehiculo_autorizacion_sanitaria">
                            <option value="SI">SI</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">* Caja, Contenedor o Cisterna, con Aislamiento TÃ©rmico (Isotermo)</label>
                        <select class="form-select shadow-sm" name="vehiculo_isotermo" required>
                            <option value="SI">SI</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">* Cuenta con Unidad de FrÃ­o</label>
                        <select class="form-select shadow-sm" name="vehiculo_unidad_frio" required>
                            <option value="SI">SI</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>

                    <!-- PRODUCTO QUE TRANSPORTA -->
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark d-block">* Producto que Transporta (Seleccione los que apliquen):</label>
                        <div class="d-flex flex-wrap gap-3 p-2 border rounded bg-white">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="producto_transporta[]" value="POLLO" id="prod_pollo">
                                <label class="form-check-label" for="prod_pollo">Pollo</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="producto_transporta[]" value="CERDO" id="prod_cerdo">
                                <label class="form-check-label" for="prod_cerdo">Cerdo</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="producto_transporta[]" value="BOVINO/BUFALINO" id="prod_bovino">
                                <label class="form-check-label" for="prod_bovino">Bovino / Bufalino</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="producto_transporta[]" value="VISCERAS" id="prod_visceras">
                                <label class="form-check-label" for="prod_visceras">Productos CÃ¡rnicos Comestibles (VÃ­sceras)</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Otra Especie (Especifique)</label>
                        <input type="text" class="form-control shadow-sm" name="producto_otra_especie">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">* Horario y DÃ­as de OperaciÃ³n</label>
                        <input type="text" class="form-control shadow-sm" name="horario_dias_operacion" placeholder="Ej: Lunes a SÃ¡bado 04:00 AM - 12:00 PM" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-dark">* NÃºmero de Trabajadores (Incluido Conductor y Ayudantes)</label>
                        <input type="number" class="form-control shadow-sm" name="numero_trabajadores" min="1" value="1" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- CONCEPTO SANITARIO DE LA ÃšLTIMA VISITA -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">
                Concepto Sanitario de la Ãšltima Visita
            </h5>
            <div class="row g-3 p-3 bg-light rounded border">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Fecha de la Ãšltima InspecciÃ³n</label>
                    <input type="date" class="form-control shadow-sm" name="ultima_visita_fecha">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Concepto Emitido</label>
                    <select class="form-select shadow-sm" name="ultima_visita_concepto">
                        <option value="" selected disabled>Seleccione...</option>
                        <option value="FAVORABLE">FAVORABLE</option>
                        <option value="FAVORABLE CON REQUERIMIENTOS">FAVORABLE CON REQUERIMIENTOS / PENDIENTE</option>
                        <option value="DESFAVORABLE">DESFAVORABLE</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">% de Cumplimiento Ãšltima InspecciÃ³n</label>
                    <div class="input-group shadow-sm">
                        <input type="number" class="form-control" name="ultima_visita_porcentaje" min="0" max="100" step="0.1">
                        <span class="input-group-text">%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- MOTIVO DE LA VISITA -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">
                * Motivo de la Visita
            </h5>
            <div class="row g-2 p-3 bg-light rounded border">
                <div class="col-md-6 col-lg-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="motivo_visita" value="PROGRAMACION" id="mot1" checked>
                        <label class="form-check-label" for="mot1">PROGRAMACIÃ“N</label>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="motivo_visita" value="SOLICITUD DEL INTERESADO" id="mot2">
                        <label class="form-check-label" for="mot2">SOLICITUD DEL INTERESADO</label>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="motivo_visita" value="ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS" id="mot3">
                        <label class="form-check-label" for="mot3">ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS</label>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="motivo_visita" value="SOLICITUD OFICIAL" id="mot4">
                        <label class="form-check-label" for="mot4">SOLICITUD OFICIAL</label>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="motivo_visita" value="EVENTO DE INTERES EN SALUD PUBLICA" id="mot5">
                        <label class="form-check-label" for="mot5">EVENTO DE INTERÃ‰S EN SALUD PÃšBLICA</label>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="motivo_visita" value="SOLICITUD DE PRACTICA DE PRUEBAS/PROCESOS SANCIONATORIOS" id="mot6">
                        <label class="form-check-label" for="mot6">SANCIONATORIOS / PRUEBAS</label>
                    </div>
                </div>
                <div class="col-12 mt-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white fw-bold">OTRO:</span>
                        <input type="text" class="form-control" name="motivo_visita_otro" placeholder="Especifique otro motivo...">
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-warning py-2 px-3 small my-3 fw-bold">
            <i class="fa-solid fa-circle-exclamation me-1"></i> IMPORTANTE: El vehÃ­culo debe estar cargado al momento de realizar la inspecciÃ³n.
        </div>

        <!-- BLOQUE DE EVALUACIÃ“N SANITARIA -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-danger ps-2">
                EvaluaciÃ³n Sanitaria del VehÃ­culo
            </h5>
            
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered align-middle bg-white" id="tabla-evaluacion-043">
                    <thead class="table-dark text-center small">
                        <tr>
                            <th style="width: 5%;">ITEM</th>
                            <th style="width: 40%;">REQUISITOS A EVALUAR Y NORMATIVIDAD</th>
                            <th style="width: 25%;">CALIFICACIÃ“N</th>
                            <th style="width: 5%;">CRÃTICO</th>
                            <th style="width: 25%;">HALLAZGOS Y OBSERVACIONES</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        
                        <!-- BLOQUE 1 -->
                        <tr class="table-secondary fw-bold">
                            <td colspan="5">1. CONDICIONES SANITARIAS DEL VEHÃCULO (11% del total)</td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">1.1</td>
                            <td>
                                <strong>DiseÃ±o sanitario del vehÃ­culo.</strong><br>
                                <span class="text-muted extra-small">Res. 3009/2010, Art. 68 N. 1.1, 1.2, 1.5; Res. 2505/2004 Art. 4; Res. 240/2013 Art. 131; Res. 242/2013 Art. 56.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_1_1" data-bloque="1" data-v-a="11" data-v-ar="5.5" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [11 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [5.5 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center">
                                <input class="form-check-input eval-critico" type="checkbox" name="critico_1_1" value="C">
                            </td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_1_1" rows="2"></textarea></td>
                        </tr>
                        <!-- RESUMEN BLOQUE 1 -->
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="border border-primary rounded p-2 my-2 bg-light d-flex justify-content-between align-items-center shadow-sm">
                                    <span class="fw-bold text-dark me-2">Resultado Bloque 1 (Condiciones Sanitarias):</span>
                                    <div class="d-flex gap-3 align-items-center">
                                        <span class="fw-bold text-success">A: <span id="cant-a-1">1</span></span>
                                        <span class="fw-bold text-warning">AR: <span id="cant-ar-1">0</span></span>
                                        <span class="fw-bold text-danger">I: <span id="cant-i-1">0</span></span>
                                        <span class="fw-bold text-primary border-start ps-3">Cumplimiento: <span id="pct-bloque-1">100%</span></span>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- BLOQUE 2 -->
                        <tr class="table-secondary fw-bold">
                            <td colspan="5">2. REQUISITOS EQUIPOS Y UTENSILIOS (11% del total)</td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">2.1</td>
                            <td>
                                <strong>Condiciones de los equipos y utensilios.</strong><br>
                                <span class="text-muted extra-small">Res. 2505/2004, Res. 683, 4142, 4143/2012; Res. 834, 835/2013; Res. 3009/2010; Res. 240/2013; Res. 242/2013.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_2_1" data-bloque="2" data-v-a="11" data-v-ar="5.5" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [11 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [5.5 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center">
                                <input class="form-check-input eval-critico" type="checkbox" name="critico_2_1" value="C">
                            </td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_2_1" rows="2"></textarea></td>
                        </tr>
                        <!-- RESUMEN BLOQUE 2 -->
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="border border-primary rounded p-2 my-2 bg-light d-flex justify-content-between align-items-center shadow-sm">
                                    <span class="fw-bold text-dark me-2">Resultado Bloque 2 (Equipos y Utensilios):</span>
                                    <div class="d-flex gap-3 align-items-center">
                                        <span class="fw-bold text-success">A: <span id="cant-a-2">1</span></span>
                                        <span class="fw-bold text-warning">AR: <span id="cant-ar-2">0</span></span>
                                        <span class="fw-bold text-danger">I: <span id="cant-i-2">0</span></span>
                                        <span class="fw-bold text-primary border-start ps-3">Cumplimiento: <span id="pct-bloque-2">100%</span></span>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- BLOQUE 3 -->
                        <tr class="table-secondary fw-bold">
                            <td colspan="5">3. PERSONAL MANIPULADOR DE ALIMENTOS (32% del total)</td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">3.1</td>
                            <td>
                                <strong>Estado de salud.</strong><br>
                                <span class="text-muted extra-small">Res. 3009/2010 Art. 15; Res. 240/2013 Art. 14; Res. 242/2013 Art. 13.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_3_1" data-bloque="3" data-v-a="11" data-v-ar="5.5" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [11 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [5.5 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_3_1" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_3_1" rows="2"></textarea></td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">3.2</td>
                            <td>
                                <strong>Reconocimiento MÃ©dico.</strong><br>
                                <span class="text-muted extra-small">Res. 3009/2010 Art. 15; Res. 240/2013 Art. 14; Res. 242/2013 Art. 13.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_3_2" data-bloque="3" data-v-a="4" data-v-ar="2" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [4 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [2 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_3_2" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_3_2" rows="2"></textarea></td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">3.3</td>
                            <td>
                                <strong>PrÃ¡cticas higiÃ©nicas.</strong><br>
                                <span class="text-muted extra-small">Res. 3009/2010 Art. 15 N.3; Res. 240/2013 Art. 14; Res. 242/2013.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_3_3" data-bloque="3" data-v-a="11" data-v-ar="5.5" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [11 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [5.5 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_3_3" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_3_3" rows="2"></textarea></td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">3.4</td>
                            <td>
                                <strong>EducaciÃ³n y CapacitaciÃ³n.</strong><br>
                                <span class="text-muted extra-small">Res. 3009/2010 Art. 15 N.2; Res. 240/2013 Art. 14; Res. 242/2013.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_3_4" data-bloque="3" data-v-a="6" data-v-ar="3" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [6 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [3 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_3_4" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_3_4" rows="2"></textarea></td>
                        </tr>
                        <!-- RESUMEN BLOQUE 3 -->
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="border border-primary rounded p-2 my-2 bg-light d-flex justify-content-between align-items-center shadow-sm">
                                    <span class="fw-bold text-dark me-2">Resultado Bloque 3 (Manipulador de Alimentos):</span>
                                    <div class="d-flex gap-3 align-items-center">
                                        <span class="fw-bold text-success">A: <span id="cant-a-3">4</span></span>
                                        <span class="fw-bold text-warning">AR: <span id="cant-ar-3">0</span></span>
                                        <span class="fw-bold text-danger">I: <span id="cant-i-3">0</span></span>
                                        <span class="fw-bold text-primary border-start ps-3">Cumplimiento: <span id="pct-bloque-3">100%</span></span>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- BLOQUE 4 -->
                        <tr class="table-secondary fw-bold">
                            <td colspan="5">4. SANEAMIENTO (11% del total)</td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">4.1</td>
                            <td>
                                <strong>Limpieza del vehÃ­culo.</strong><br>
                                <span class="text-muted extra-small">Res. 3009/2010 Art. 68 N.4.2; Res. 240/2013 Art. 131; Res. 242/2013.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_4_1" data-bloque="4" data-v-a="11" data-v-ar="5.5" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [11 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [5.5 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_4_1" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_4_1" rows="2"></textarea></td>
                        </tr>
                        <!-- RESUMEN BLOQUE 4 -->
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="border border-primary rounded p-2 my-2 bg-light d-flex justify-content-between align-items-center shadow-sm">
                                    <span class="fw-bold text-dark me-2">Resultado Bloque 4 (Saneamiento):</span>
                                    <div class="d-flex gap-3 align-items-center">
                                        <span class="fw-bold text-success">A: <span id="cant-a-4">1</span></span>
                                        <span class="fw-bold text-warning">AR: <span id="cant-ar-4">0</span></span>
                                        <span class="fw-bold text-danger">I: <span id="cant-i-4">0</span></span>
                                        <span class="fw-bold text-primary border-start ps-3">Cumplimiento: <span id="pct-bloque-4">100%</span></span>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- BLOQUE 5 -->
                        <tr class="table-secondary fw-bold">
                            <td colspan="5">5. REQUISITOS HIGIÃ‰NICOS (35% del total)</td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">5.1</td>
                            <td>
                                <strong>Procedencia Materia Prima.</strong><br>
                                <span class="text-muted extra-small">Ley 09/1979; Res. 402/2002; Res. 5109/2005; Dec. 1500/2007; Res. 3009/2010.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_5_1" data-bloque="5" data-v-a="11" data-v-ar="5.5" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [11 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [5.5 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_5_1" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_5_1" rows="2"></textarea></td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">5.2</td>
                            <td>
                                <strong>Condiciones de Transporte.</strong><br>
                                <span class="text-muted extra-small">Res. 3009/2010 Art. 68 N.3.2; Res. 240/2013; Res. 242/2013.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_5_2" data-bloque="5" data-v-a="11" data-v-ar="5.5" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [11 pts]</option>
                                    <option value="AR">Aceptable c/ Requerimiento (AR) - [5.5 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_5_2" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_5_2" rows="2"></textarea></td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">5.3</td>
                            <td>
                                <strong>Cadena de FrÃ­o.</strong><br>
                                <span class="text-muted extra-small">Dec. 1500/2007; Res. 3009/2010 Art. 66; Res. 240/2013; Res. 242/2013.</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm eval-select" name="eval_5_3" data-bloque="5" data-v-a="13" data-v-ar="0" data-v-i="0">
                                    <option value="A" selected>Aceptable (A) - [13 pts]</option>
                                    <option value="I">Inaceptable (I) - [0 pts]</option>
                                </select>
                            </td>
                            <td class="text-center"><input class="form-check-input eval-critico" type="checkbox" name="critico_5_3" value="C"></td>
                            <td><textarea class="form-control form-control-sm" name="hallazgo_5_3" rows="2"></textarea></td>
                        </tr>
                        <tr>
                            <td colspan="5">
                                <div class="row g-2 align-items-end">
                                    <div class="col-12"><strong>Temperatura registrada del producto (Â°C)</strong></div>
                                    <div class="col-md-4"><label class="form-label small">Bovinos / bufalinos</label><input class="form-control form-control-sm" type="number" step="0.1" name="temperatura_bovinos"></div>
                                    <div class="col-md-4"><label class="form-label small">Porcinos</label><input class="form-control form-control-sm" type="number" step="0.1" name="temperatura_porcinos"></div>
                                    <div class="col-md-4"><label class="form-label small">Aves</label><input class="form-control form-control-sm" type="number" step="0.1" name="temperatura_aves"></div>
                                </div>
                            </td>
                        </tr>
                        <!-- RESUMEN BLOQUE 5 -->
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="border border-primary rounded p-2 my-2 bg-light d-flex justify-content-between align-items-center shadow-sm">
                                    <span class="fw-bold text-dark me-2">Resultado Bloque 5 (Requisitos HigiÃ©nicos):</span>
                                    <div class="d-flex gap-3 align-items-center">
                                        <span class="fw-bold text-success">A: <span id="cant-a-5">3</span></span>
                                        <span class="fw-bold text-warning">AR: <span id="cant-ar-5">0</span></span>
                                        <span class="fw-bold text-danger">I: <span id="cant-i-5">0</span></span>
                                        <span class="fw-bold text-primary border-start ps-3">Cumplimiento: <span id="pct-bloque-5">100%</span></span>
                                    </div>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        <!-- DICTAMEN Y CONCEPTO SANITARIO -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-success ps-2">
                II. Concepto Sanitario Resultado de la Visita
            </h5>
            
            <div class="row g-3 p-3 bg-light rounded border align-items-center">
                <div class="col-md-4 text-center">
                    <label class="form-label fw-bold text-dark d-block">PORCENTAJE DE CUMPLIMIENTO</label>
                    <div class="display-5 fw-bold text-primary" id="porcentaje-cumplimiento-val">100%</div>
                    <input type="hidden" name="porcentaje_cumplimiento_calculado" id="porcentaje_cumplimiento_input" value="100">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-bold text-dark">CONCEPTO SANITARIO A EMITIR</label>
                    <input type="text" class="form-control form-control-lg fw-bold text-center shadow-sm" name="concepto_sanitario_emitido" id="concepto_sanitario_emitido" value="FAVORABLE" readonly>
                    <p class="text-muted small mt-2 mb-0">
                        * <strong>FAVORABLE:</strong> 80% - 100% | <strong>DESFAVORABLE:</strong> &lt; 80% o un requisito crÃ­tico calificado como inaceptable (I).
                    </p>
                </div>
            </div>
        </div>

        <!-- III. MUESTRAS Y IV. REQUERIMIENTOS -->
        <div class="mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 border rounded bg-light h-100">
                        <h6 class="fw-bold text-primary mb-3">III. Muestras Tomadas en el VehÃ­culo</h6>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">NÃºmero Total de Muestras Tomadas:</label>
                            <input type="number" class="form-control form-control-sm shadow-sm" name="muestras_num_total" value="0">
                        </div>
                        <div>
                            <label class="form-label small fw-bold">NÃºmero del Acta de Toma de Muestras:</label>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="muestras_num_acta">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 border rounded bg-light h-100">
                        <h6 class="fw-bold text-primary mb-3">V. AplicaciÃ³n de Medida Sanitaria de Seguridad</h6>
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="form-label small fw-bold">Â¿Aplica Medida?</label>
                                <select class="form-select form-select-sm shadow-sm" name="medida_sanitaria_aplica">
                                    <option value="NO" selected>NO</option>
                                    <option value="SI">SI</option>
                                </select>
                            </div>
                            <div class="col-8">
                                <label class="form-label small fw-bold">Â¿CuÃ¡l Medida?</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" name="medida_sanitaria_cual" placeholder="DescripciÃ³n de la medida...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VI. OBSERVACIONES -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-secondary ps-2">
                VI. Observaciones
            </h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark">Por parte de la Autoridad Sanitaria:</label>
                    <textarea class="form-control shadow-sm" name="obs_autoridad_sanitaria" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark">Por parte del Responsable del VehÃ­culo:</label>
                    <textarea class="form-control shadow-sm" name="obs_responsable_vehiculo" rows="2"></textarea>
                </div>
            </div>
        </div>

        <!-- VII. FIRMAS Y NOTIFICACIÃ“N -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">
                VII. NotificaciÃ³n y Firmas
            </h5>
            
            <p class="small text-muted mb-3">
                De la presente acta se deja copia en poder del interesado o responsable. NOTA: El acta debe ser notificada dentro de un plazo no mayor de cinco (5) dÃ­as contados a partir de la realizaciÃ³n de la visita.
            </p>

            <div class="row g-3">
                <!-- FUNCIONARIO 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="p-2 border rounded bg-light text-center">
                        <span class="badge bg-primary mb-2">FUNCIONARIO SALUD 1</span>
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="f1_nombre" placeholder="Nombre completo" required>
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="f1_cedula" placeholder="CÃ©dula" required>
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="f1_cargo" value="TÃ©cnico Sanitario">
                        <input type="text" class="form-control form-control-sm mb-2 shadow-sm" name="f1_institucion" value="AlcaldÃ­a El Carmen de Viboral">
                        
                        <label class="fw-bold small text-primary d-block mb-1">Firma:</label>
                        <canvas id="canvas-f1-043" data-nombre-firma="f1_043" class="bg-white border rounded w-100" style="height: 90px; cursor: crosshair; background-color: #ffffff !important; color-scheme: light !important;"></canvas>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" id="clear-f1-043">Limpiar</button>
                    </div>
                </div>

                <!-- FUNCIONARIO 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="p-2 border rounded bg-light text-center">
                        <span class="badge bg-secondary mb-2">FUNCIONARIO SALUD 2</span>
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="f2_nombre" placeholder="Nombre completo">
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="f2_cedula" placeholder="CÃ©dula">
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="f2_cargo" placeholder="Cargo">
                        <input type="text" class="form-control form-control-sm mb-2 shadow-sm" name="f2_institucion" value="AlcaldÃ­a El Carmen de Viboral">
                        
                        <label class="fw-bold small text-primary d-block mb-1">Firma:</label>
                        <canvas id="canvas-f2-043" data-nombre-firma="f2_043" class="bg-white border rounded w-100" style="height: 90px; cursor: crosshair; background-color: #ffffff !important; color-scheme: light !important;"></canvas>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" id="clear-f2-043">Limpiar</button>
                    </div>
                </div>

                <!-- RESPONSABLE VEHÃCULO 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="p-2 border rounded bg-light text-center">
                        <span class="badge bg-success mb-2">RESPONSABLE VEHÃCULO</span>
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="r1_nombre" placeholder="Nombre completo" required>
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="r1_cedula" placeholder="CÃ©dula" required>
                        <input type="text" class="form-control form-control-sm mb-2 shadow-sm" name="r1_cargo" placeholder="Ej: Conductor / Propietario">
                        
                        <label class="fw-bold small text-primary d-block mb-1">Firma:</label>
                        <canvas id="canvas-r1-043" data-nombre-firma="r1_043" class="bg-white border rounded w-100" style="height: 90px; cursor: crosshair; background-color: #ffffff !important; color-scheme: light !important;"></canvas>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" id="clear-r1-043">Limpiar</button>
                    </div>
                </div>

                <!-- RESPONSABLE VEHÃCULO 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="p-2 border rounded bg-light text-center">
                        <span class="badge bg-dark mb-2">ACOMPAÃ‘ANTE / OTRO</span>
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="r2_nombre" placeholder="Nombre completo">
                        <input type="text" class="form-control form-control-sm mb-1 shadow-sm" name="r2_cedula" placeholder="CÃ©dula">
                        <input type="text" class="form-control form-control-sm mb-2 shadow-sm" name="r2_cargo" placeholder="Cargo">
                        
                        <label class="fw-bold small text-primary d-block mb-1">Firma:</label>
                        <canvas id="canvas-r2-043" data-nombre-firma="r2_043" class="bg-white border rounded w-100" style="height: 90px; cursor: crosshair; background-color: #ffffff !important; color-scheme: light !important;"></canvas>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" id="clear-r2-043">Limpiar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MÃ“DULO FOTO Y GPS -->
        <div class="col-12 my-3">
            <div class="card border-primary shadow-sm">
                <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
                    <i class="fas fa-camera me-2"></i> Evidencia FotogrÃ¡fica de la InspecciÃ³n
                </div>
                <div class="card-body">
                    <div class="form-group mb-2">
                        <label for="input-foto-evidencia-043" class="form-label fw-bold">Adjuntar o Tomar Foto:</label>
                        <input type="file" class="form-control input-evidencia-foto" id="input-foto-evidencia-043" name="foto_evidencia" accept="image/*" capture="environment" onchange="procesarFotoEvidencia(this)">
                        <small class="form-text text-muted d-block mt-1">Sube una imagen o toma una foto desde tu dispositivo.</small>
                    </div>

                    <div class="d-flex align-items-center mt-3">
                        <button type="button" id="btn-capturar-ubicacion-043" class="btn btn-sm btn-outline-primary btn-vincular-gps">
                            <i class="fa-solid fa-location-crosshairs me-1"></i>Vincular Coordenadas GPS
                        </button>
                        <span id="gps-status-043" class="gps-status-label ms-2 small text-muted"></span>
                    </div>

                    <div class="contenedor-preview-foto text-center mt-3" style="display: none;">
                        <img id="preview-foto-evidencia-043" class="img-fluid rounded border shadow-sm img-preview-webp" src="" style="max-height: 250px; object-fit: contain;"/>
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFotoEvidencia(this)">
                                <i class="fas fa-trash-alt me-1"></i>Eliminar Foto
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Campo oculto necesario para exportar.php -->
        <input type="hidden" name="foto_evidencia_b64" id="foto_evidencia_b64">

        <!-- BOTONES DE ACCIÃ“N UNIFICADOS DE CORTE -->
        <div class="col-12 text-end pt-3 border-top d-flex justify-content-end gap-3">
            <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="043">
                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
            </button>
            <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="043">
                <i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF
            </button>
        </div>
    </form>
    </div>
</div>

<!-- LÃ“GICA DE CÃLCULO DE PORCENTAJE EN JS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-acta-gsa-043');
    const syncMetadata = () => {
        const placa = form.querySelector('[name="vehiculo_placa"]')?.value.trim() || '';
        const propietario = form.querySelector('[name="propietario_nombre"]')?.value.trim() || '';
        document.getElementById('nombre_establecimiento_043').value = `VehÃ­culo ${placa}${propietario ? ` Â· ${propietario}` : ''}`.trim();
        document.getElementById('establecimiento_043').value = document.getElementById('nombre_establecimiento_043').value;
        document.getElementById('fecha_visita_043').value = form.querySelector('[name="fecha_acta"]')?.value || '';
        document.getElementById('acta_numero_043').value = form.querySelector('[name="num_acta"]')?.value || '';
        document.getElementById('inspector_nombre_043').value = form.querySelector('[name="f1_nombre"]')?.value || '';
    };
    form.addEventListener('input', syncMetadata);
    form.addEventListener('change', syncMetadata);
    syncMetadata();

    const evalSelects = document.querySelectorAll('#tabla-evaluacion-043 .eval-select');
    const criticoChecks = document.querySelectorAll('#tabla-evaluacion-043 .eval-critico');
    const displayPorcentaje = document.getElementById('porcentaje-cumplimiento-val');
    const inputPorcentaje = document.getElementById('porcentaje_cumplimiento_input');
    const inputConcepto = document.getElementById('concepto_sanitario_emitido');
    const medidaSelect = document.querySelector('[name="medida_sanitaria_aplica"]');

    function calcularConcepto043() {
        let sumaPuntosGlobal = 0;
        let hayCriticoInaceptable = false;

        // Estructura para acumular estadÃ­sticas por bloque (del 1 al 5)
        const bloques = {
            1: { a: 0, ar: 0, i: 0, obtenido: 0, maximo: 0 },
            2: { a: 0, ar: 0, i: 0, obtenido: 0, maximo: 0 },
            3: { a: 0, ar: 0, i: 0, obtenido: 0, maximo: 0 },
            4: { a: 0, ar: 0, i: 0, obtenido: 0, maximo: 0 },
            5: { a: 0, ar: 0, i: 0, obtenido: 0, maximo: 0 }
        };

        evalSelects.forEach(select => {
            const val = select.value;
            const bId = select.dataset.bloque;
            const maxPts = parseFloat(select.dataset.vA || 0);

            if (bloques[bId]) {
                bloques[bId].maximo += maxPts;
            }

            if (val === 'A') {
                const pts = parseFloat(select.dataset.vA || 0);
                sumaPuntosGlobal += pts;
                if (bloques[bId]) {
                    bloques[bId].a++;
                    bloques[bId].obtenido += pts;
                }
            } else if (val === 'AR') {
                const pts = parseFloat(select.dataset.vAr || 0);
                sumaPuntosGlobal += pts;
                if (bloques[bId]) {
                    bloques[bId].ar++;
                    bloques[bId].obtenido += pts;
                }
            } else if (val === 'I') {
                const pts = parseFloat(select.dataset.vI || 0);
                sumaPuntosGlobal += pts;
                if (bloques[bId]) {
                    bloques[bId].i++;
                    bloques[bId].obtenido += pts;
                }
            }
        });

        // Actualizar estadÃ­sticas individuales por bloque en el DOM
        for (let i = 1; i <= 5; i++) {
            const cantA = document.getElementById(`cant-a-${i}`);
            const cantAR = document.getElementById(`cant-ar-${i}`);
            const cantI = document.getElementById(`cant-i-${i}`);
            const pctElem = document.getElementById(`pct-bloque-${i}`);

            if (cantA) cantA.textContent = bloques[i].a;
            if (cantAR) cantAR.textContent = bloques[i].ar;
            if (cantI) cantI.textContent = bloques[i].i;

            if (pctElem) {
                const max = bloques[i].maximo;
                const pctBloque = max > 0 ? Math.round((bloques[i].obtenido / max) * 100) : 0;
                pctElem.textContent = pctBloque + '%';
            }
        }

        // Solo un aspecto marcado como crÃ­tico y calificado I fuerza concepto desfavorable.
        criticoChecks.forEach(check => {
            const sufijo = check.name.replace('critico_', '');
            const evaluacion = document.querySelector(`[name="eval_${sufijo}"]`);
            if (check.checked && evaluacion && evaluacion.value === 'I') hayCriticoInaceptable = true;
        });

        // CÃ¡lculo global de la visita
        const porcentaje = Math.round(sumaPuntosGlobal);
        displayPorcentaje.textContent = porcentaje + '%';
        inputPorcentaje.value = porcentaje;

        if (hayCriticoInaceptable && medidaSelect) {
            medidaSelect.value = 'SI';
        }

        if (porcentaje >= 80 && !hayCriticoInaceptable) {
            inputConcepto.value = 'FAVORABLE';
            inputConcepto.className = 'form-control form-control-lg fw-bold text-center shadow-sm text-success border-success';
        } else {
            inputConcepto.value = 'DESFAVORABLE';
            inputConcepto.className = 'form-control form-control-lg fw-bold text-center shadow-sm text-danger border-danger';
        }
    }

    evalSelects.forEach(select => select.addEventListener('change', calcularConcepto043));
    criticoChecks.forEach(check => check.addEventListener('change', calcularConcepto043));
    if (medidaSelect) medidaSelect.addEventListener('change', calcularConcepto043);
    
    // Inicializar cÃ¡lculo al cargar la pÃ¡gina
    calcularConcepto043();
});

document.addEventListener('DOMContentLoaded', () => {
    
    // DelegaciÃ³n de eventos para el botÃ³n de vincular coordenadas
    document.addEventListener('click', function (e) {
        // Detectar si se hizo clic en el botÃ³n o dentro de su icono/texto
        const btnGPS = e.target.closest('.btn-vincular-gps, [id^="btn-capturar-ubicacion"]');
        
        if (btnGPS) {
            e.preventDefault();
            capturarCoordenadasGPS(btnGPS);
        }
    });

});

/**
 * FunciÃ³n genÃ©rica para obtener las coordenadas GPS del navegador
 * @param {HTMLElement} btnElemento - El botÃ³n que activÃ³ la acciÃ³n
 */
function capturarCoordenadasGPS(btnElemento) {
    // 1. Obtener el contenedor principal o tarjeta del formulario actual
    const contenedorCard = btnElemento.closest('.clay-card, .card-body, form') || document;
    
    // 2. Buscar el label de estado mÃ¡s cercano (por clase o id comodÃ­n)
    let statusLabel = contenedorCard.querySelector('.gps-status-label, [id^="gps-status"]');
    
    // 3. Buscar campos ocultos para lat/lng si existen
    let inputLat = contenedorCard.querySelector('.input-gps-lat, input[name="latitud"]');
    let inputLng = contenedorCard.querySelector('.input-gps-lng, input[name="longitud"]');

    // Verificar si la geolocalizaciÃ³n estÃ¡ disponible en el navegador
    if (!navigator.geolocation) {
        if (statusLabel) {
            statusLabel.textContent = "Error: GeolocalizaciÃ³n no soportada por el navegador.";
            statusLabel.className = "ms-2 small text-danger";
        }
        return;
    }

    // Actualizar UI - Estado cargando
    btnElemento.disabled = true;
    const textoOriginal = btnElemento.innerHTML;
    btnElemento.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-1"></i>Obteniendo ubicaciÃ³n...`;
    
    if (statusLabel) {
        statusLabel.textContent = "Buscando seÃ±al GPS...";
        statusLabel.className = "ms-2 small text-warning";
    }

    // Opciones de GeolocalizaciÃ³n (alta precisiÃ³n)
    const opcionesGPS = {
        enableHighAccuracy: true, // Solicita la mÃ¡xima precisiÃ³n (GPS del mÃ³vil)
        timeout: 10000,          // Tiempo lÃ­mite de 10 segundos
        maximumAge: 0            // No usar posiciones guardadas en cachÃ©
    };

    // Solicitar ubicaciÃ³n
    navigator.geolocation.getCurrentPosition(
        (posicion) => {
            const lat = posicion.coords.latitude.toFixed(6);
            const lng = posicion.coords.longitude.toFixed(6);

            // Asignar a inputs si existen
            if (inputLat) inputLat.value = lat;
            if (inputLng) inputLng.value = lng;

            // Guardar atributivamente en el botÃ³n
            btnElemento.setAttribute('data-lat', lat);
            btnElemento.setAttribute('data-lng', lng);

            // Restaurar botÃ³n y mostrar Ã©xito
            btnElemento.disabled = false;
            btnElemento.innerHTML = `<i class="fa-solid fa-location-dot me-1"></i>UbicaciÃ³n Vinculada`;
            btnElemento.classList.remove('btn-outline-primary');
            btnElemento.classList.add('btn-success');

            if (statusLabel) {
                statusLabel.textContent = `Lat: ${lat}, Lng: ${lng}`;
                statusLabel.className = "ms-2 small text-success fw-bold";
            }
        },
        (error) => {
            btnElemento.disabled = false;
            btnElemento.innerHTML = textoOriginal;

            let mensajeError = "Error al obtener ubicaciÃ³n.";
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    mensajeError = "Permiso de GPS denegado por el usuario.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    mensajeError = "UbicaciÃ³n no disponible.";
                    break;
                case error.TIMEOUT:
                    mensajeError = "Tiempo de espera agotado al buscar GPS.";
                    break;
            }

            if (statusLabel) {
                statusLabel.textContent = mensajeError;
                statusLabel.className = "ms-2 small text-danger";
            }
        },
        opcionesGPS
    );
}
</script>
</main>

<script src=../assets/js/guardar-actas.js></script>
</body>
</html>
