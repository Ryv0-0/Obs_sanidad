<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-030.php
 * FORMATO: FT-GSA-030 - ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO
 */

$id_edicion = $_GET['id'] ?? null;
$registro_data = null;

if ($id_edicion && isset($pdo)) {
    $stmt = $pdo->prepare("SELECT * FROM actas_inspeccion WHERE id = :id");
    $stmt->execute([':id' => $id_edicion]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $registro_data = json_decode($row['datos_json'], true);
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
    .header-institucional { background-color: #0b2545; color: white; border-top-left-radius: 12px; border-top-right-radius: 12px; padding: 30px; }
    .card-formulario-principal { border-radius: 12px; border: none; box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08); overflow: hidden; background-color: #ffffff; }
    .table-evaluacion th, .table-evaluacion td { vertical-align: middle; font-size: 0.85rem; }
    .box-estadistica-bloque {
        border: 1px dashed #6c757d;
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 0.85rem;
    }
</style>

<div class="container my-4" id="modulo-formulario-acta-030">
    
    <div class="mb-3">
        <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
        </a>
    </div>

    <div class="card card-formulario-principal mb-5">
        <div class="header-institucional">
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-drumstick-bite me-2"></i>FT-GSA-030: Acta de Inspección Sanitaria - Carne y Derivados</h3>
            <p class="text-white-50 small mb-3">Ecosistema de Gestión de Sanidad - Código: FT-GSA-030 V: 1</p>
            <span class="badge bg-light text-dark fw-bold px-3 py-2 shadow-sm"><i class="fa-solid fa-building-columns me-1"></i> Alcaldía de El Carmen de Viboral</span>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="../plantillas/plantilla_acta_030_pdf.php" method="POST" id="formActa030" target="_blank" novalidate>
                
                <input type="hidden" name="formato" value="ft-gsa-030">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

                <!-- 1. APERTURA Y TIPO DE ESTABLECIMIENTO -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-danger ps-2">1. Apertura y Tipo de Establecimiento</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Ciudad *</label>
                            <input type="text" class="form-control shadow-sm" name="municipio_030" value="El Carmen de Viboral" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fecha de la Diligencia *</label>
                            <input type="date" class="form-control shadow-sm" name="fecha_apertura" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Acta N° *</label>
                            <input type="text" class="form-control shadow-sm" name="acta_numero_030" required placeholder="Ej: AMS-CARNE-2026-001">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Tipo de Establecimiento (Almacenamiento y/o Distribución de Carne) *</label>
                            <div class="d-flex gap-4 mt-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipo_refrigerado" value="SI" id="refri">
                                    <label class="form-check-label fw-bold" for="refri">REFRIGERADOS</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tipo_congelado" value="SI" id="congelado">
                                    <label class="form-check-label fw-bold" for="congelado">CONGELADOS</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">2. Identificación del Establecimiento</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Razón Social *</label>
                            <input type="text" class="form-control shadow-sm" name="razon_social_030" required placeholder="Razón social">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Cédula / NIT *</label>
                            <input type="text" class="form-control shadow-sm" name="nit_030" required placeholder="NIT o CC">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Número de Inscripción</label>
                            <input type="text" class="form-control shadow-sm" name="num_inscripcion_030" placeholder="N° Inscripción">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Nombre Comercial *</label>
                            <input type="text" class="form-control shadow-sm" name="nombre_comercial_030" required placeholder="Nombre comercial">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Matrícula Mercantil</label>
                            <input type="text" class="form-control shadow-sm" name="matricula_mercantil_030" placeholder="Matrícula mercantil">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark">Dirección Exacta *</label>
                            <input type="text" class="form-control shadow-sm" name="direccion_030" required placeholder="Dirección">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Teléfono(s)</label>
                            <input type="tel" class="form-control shadow-sm" name="telefono_030" placeholder="Teléfono">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Correo Electrónico</label>
                            <input type="email" class="form-control shadow-sm" name="correo_030" placeholder="correo@dominio.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Propietario *</label>
                            <input type="text" class="form-control shadow-sm" name="propietario_030" required placeholder="Nombre propietario">
                        </div>
                    </div>
                </div>

                <!-- 3. MOTIVO DE LA VISITA Y CONCEPTO ANTERIOR -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">3. Motivo de la Visita y Antecedentes</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Motivo de la Visita *</label>
                            <select class="form-select shadow-sm" name="motivo_visita_030" required>
                                <option value="" selected disabled>Seleccione el motivo...</option>
                                <option value="PROGRAMACIÓN">Programación</option>
                                <option value="SOLICITUD DEL INTERESADO">Solicitud del Interesado</option>
                                <option value="ASOCIADA A PQRS">Asociada a Peticiones, Quejas y Reclamos (PQRS)</option>
                                <option value="SOLICITUD OFICIAL">Solicitud Oficial</option>
                                <option value="EVENTO DE INTERÉS EN SALUD PÚBLICA">Evento de Interés en Salud Pública</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fecha Última Visita</label>
                            <input type="date" class="form-control shadow-sm" name="fecha_ultima_visita">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">% Cumplimiento Anterior</label>
                            <input type="text" class="form-control shadow-sm" name="porcentaje_anterior" placeholder="Ej: 85%">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Concepto Anterior</label>
                            <input type="text" class="form-control shadow-sm" name="concepto_anterior" placeholder="Ej: Favorable con Requerimientos">
                        </div>
                    </div>
                </div>

                <!-- 4. EVALUACIÓN TÉCNICA DETALLADA (5 BLOQUES) -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">4. Evaluación Técnica por Bloques (Normativa Cárnica)</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-evaluacion shadow-sm">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th style="width: 25%;">Aspecto a Evaluar</th>
                                    <th style="width: 40%;">Criterio Técnico y Normativo</th>
                                    <th style="width: 15%;">Calificación</th>
                                    <th style="width: 20%;">Hallazgos / Observaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- BLOQUE 1 -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold">1. CONDICIONES SANITARIAS DE INSTALACIONES Y PROCESO</td></tr>
                                <tr>
                                    <td><strong>1.1. Localización y diseño</strong><br><small class="text-muted">Dec. 1500 Art. 26 / Res. 3009</small></td>
                                    <td>Ubicación alejada de focos de insalubridad, estructura resistente al medio ambiente, separación física de vivienda.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-1" name="calif_1_1" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_1_1" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td><strong>1.2. Pisos y Paredes</strong><br><small class="text-muted">Dec. 1500 Art. 26</small></td>
                                    <td>Sin grietas, lavables, impermeables, colores claros, uniones romas, pendiente y rejillas de drenaje protegidas.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-1" name="calif_1_2" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_1_2" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td><strong>1.3. Techos, Iluminación y Ventilación</strong><br><small class="text-muted">Dec. 1500 Art. 26</small></td>
                                    <td>Techos sin hongos ni grietas, iluminación sin sombras con protección, flujo de aire unidireccional y sin condensación.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-1" name="calif_1_3" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_1_3" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td><strong>1.4. Instalaciones Sanitarias</strong><br><small class="text-muted">Dec. 1500 Art. 26</small></td>
                                    <td>Servicios sanitarios y vestidores suficientes, independientes, lavamanos con accionamiento no manual y dotados.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-1" name="calif_1_4" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_1_4" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="box-estadistica-bloque d-flex justify-content-around align-items-center">
                                            <span>Favorables (A): <strong id="b1_fav" class="text-success">4</strong></span>
                                            <span>Requerimientos (AR): <strong id="b1_ar" class="text-warning text-dark">0</strong></span>
                                            <span>Desfavorables (I): <strong id="b1_i" class="text-danger">0</strong></span>
                                            <span>% Bloque: <strong id="b1_pct" class="text-primary">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 2 -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold">2. EQUIPOS Y UTENSILIOS</td></tr>
                                <tr>
                                    <td><strong>2.1. Condiciones de Equipos</strong><br><small class="text-muted">Dec. 1500 / Res. 3009</small></td>
                                    <td>Equipos de acero inoxidable, inertes, superficies lisas no porosas, instrumentos de medición de temperatura calibrados.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-2" name="calif_2_1" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_2_1" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="box-estadistica-bloque d-flex justify-content-around align-items-center">
                                            <span>Favorables (A): <strong id="b2_fav" class="text-success">1</strong></span>
                                            <span>Requerimientos (AR): <strong id="b2_ar" class="text-warning text-dark">0</strong></span>
                                            <span>Desfavorables (I): <strong id="b2_i" class="text-danger">0</strong></span>
                                            <span>% Bloque: <strong id="b2_pct" class="text-primary">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 3 -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold">3. PERSONAL MANIPULADOR DE ALIMENTOS</td></tr>
                                <tr>
                                    <td><strong>3.1. Estado de Salud</strong><br><small class="text-muted">Res. 240 / Res. 3009</small></td>
                                    <td>Ausencia de enfermedades infectocontagiosas, heridas infectadas o síntomas diarreicos.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-3" name="calif_3_1" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_3_1" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td><strong>3.2. Reconocimiento Médico y Prácticas</strong><br><small class="text-muted">Res. 562 / Dec. 1500</small></td>
                                    <td>Certificados médicos vigentes (1 año), dotación clara sin botones, calzado cerrado, lavado de manos riguroso.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-3" name="calif_3_2" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_3_2" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td><strong>3.3. Educación y Capacitación</strong><br><small class="text-muted">Res. 3009 Art. 69</small></td>
                                    <td>Plan continuo de capacitación en BPM (mínimo 10 horas anuales certificadas) con registros y evaluaciones.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-3" name="calif_3_3" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_3_3" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="box-estadistica-bloque d-flex justify-content-around align-items-center">
                                            <span>Favorables (A): <strong id="b3_fav" class="text-success">3</strong></span>
                                            <span>Requerimientos (AR): <strong id="b3_ar" class="text-warning text-dark">0</strong></span>
                                            <span>Desfavorables (I): <strong id="b3_i" class="text-danger">0</strong></span>
                                            <span>% Bloque: <strong id="b3_pct" class="text-primary">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 4 -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold">4. REQUISITOS HIGIÉNICOS Y DE PROCESO</td></tr>
                                <tr>
                                    <td><strong>4.1. Recepción y Requisitos Legales</strong><br><small class="text-muted">Dec. 1500 Art. 36</small></td>
                                    <td>Carne procedente de plantas autorizadas INVIMA, rotulado normativo y guías de transporte vigentes.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-4" name="calif_4_1" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_4_1" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td><strong>4.2. Almacenamiento y Conservación</strong><br><small class="text-muted">Dec. 1500 / Decreto 2270</small></td>
                                    <td>Cadena de frío garantizada (Canales 0°C a 7°C, Productos Cárnicos 5°C, Congelación -18°C o menor), rieles adecuados.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-4" name="calif_4_2" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_4_2" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="box-estadistica-bloque d-flex justify-content-around align-items-center">
                                            <span>Favorables (A): <strong id="b4_fav" class="text-success">2</strong></span>
                                            <span>Requerimientos (AR): <strong id="b4_ar" class="text-warning text-dark">0</strong></span>
                                            <span>Desfavorables (I): <strong id="b4_i" class="text-danger">0</strong></span>
                                            <span>% Bloque: <strong id="b4_pct" class="text-primary">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 5 -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold">5. SANEAMIENTO</td></tr>
                                <tr>
                                    <td><strong>5.1. Agua Potable y Residuos</strong><br><small class="text-muted">Dec. 1575 / Dec. 1500</small></td>
                                    <td>Agua potable suficiente, tanques lavados cada 6 meses, manejo y disposición adecuada de residuos líquidos y sólidos.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-5" name="calif_5_1" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_5_1" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td><strong>5.2. Control de Plagas y POES</strong><br><small class="text-muted">Dec. 1500 Art. 26</small></td>
                                    <td>Ausencia de plagas, programa preventivo documentado, POES implementados y agentes químicos rotulados.</td>
                                    <td class="text-center">
                                        <select class="form-select form-select-sm calif-item bloque-5" name="calif_5_2" required>
                                            <option value="A">A (Aceptable)</option>
                                            <option value="AR">AR (Con Req.)</option>
                                            <option value="I">I (Inaceptable)</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control form-control-sm" name="obs_5_2" rows="2" placeholder="Hallazgos..."></textarea></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="box-estadistica-bloque d-flex justify-content-around align-items-center">
                                            <span>Favorables (A): <strong id="b5_fav" class="text-success">2</strong></span>
                                            <span>Requerimientos (AR): <strong id="b5_ar" class="text-warning text-dark">0</strong></span>
                                            <span>Desfavorables (I): <strong id="b5_i" class="text-danger">0</strong></span>
                                            <span>% Bloque: <strong id="b5_pct" class="text-primary">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 5. CONCEPTO SANITARIO GLOBAL -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">5. Concepto Sanitario y Requerimientos</h5>
                    <div class="row g-3 bg-light p-3 rounded border">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Porcentaje de Cumplimiento:</label>
                            <input type="text" class="form-control fw-bold text-primary fs-5 shadow-sm" id="porcentaje_global_030" name="porcentaje_global_030" value="0%" readonly>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold text-dark">Concepto Sanitario Emitido (Automático) *</label>
                            <select class="form-select fw-bold shadow-sm" name="concepto_sanitario_030" id="concepto_sanitario_030" required>
                                <option value="FAVORABLE">FAVORABLE (90% - 100%)</option>
                                <option value="FAVORABLE CON REQUERIMIENTOS">FAVORABLE CON REQUERIMIENTOS (60% - 89.9%)</option>
                                <option value="DESFAVORABLE">DESFAVORABLE (&lt; 59.9%)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Medida Sanitaria de Seguridad Aplicada?</label>
                            <select class="form-select shadow-sm" name="medida_seguridad_030">
                                <option value="NO">No</option>
                                <option value="SI">Sí (Clausura / Suspensión / Decomiso)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Especifique Cuál:</label>
                            <input type="text" class="form-control shadow-sm" name="cual_medida_030" placeholder="Describa la medida si aplica">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">IV. Requerimientos Sanitarios y Plazos *</label>
                            <textarea class="form-control shadow-sm" name="requerimientos_sanitarios_030" rows="3" required placeholder="Describa las exigencias sanitarias que debe cumplir el establecimiento..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- 6. FIRMAS DE NOTIFICACIÓN OFICIALES (MÚLTIPLES) -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">7. Notificación y Firmas Colectivas</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-primary d-block mb-1">Firma Funcionario ETS 1</label>
                                <canvas id="canvasInspector1" class="bg-white border rounded shadow-inner" width="260" height="90" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.7rem;" onclick="limpiarCanvas('canvasInspector1')">Limpiar</button></div>
                                <input type="hidden" name="firma_inspector_1" id="inputFirmaInspector1">
                            </div>
                            <div class="row g-1 mt-1">
                                <div class="col-6"><input type="text" class="form-control form-control-sm" name="insp1_nombre" placeholder="Nombre"></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="insp1_cc" placeholder="C.C."></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="insp1_cargo" placeholder="Cargo"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-success d-block mb-1">Firma Quien Atiende la Visita</label>
                                <canvas id="canvasPropietario" class="bg-white border rounded shadow-inner" width="260" height="90" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.7rem;" onclick="limpiarCanvas('canvasPropietario')">Limpiar</button></div>
                                <input type="hidden" name="firma_propietario" id="inputFirmaPropietario">
                            </div>
                            <div class="row g-1 mt-1">
                                <div class="col-6"><input type="text" class="form-control form-control-sm" name="prop_nombre" placeholder="Nombre"></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="prop_cc" placeholder="C.C."></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="prop_cargo" placeholder="Cargo/Calidad"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
                <div class="col-12 my-3">
                    <div class="card border-primary shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
                            <i class="fa-solid fa-camera me-2"></i> Evidencia Fotográfica y Geolocalización
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-2">
                                <label for="input-foto-evidencia" class="form-label fw-bold">Adjuntar o Tomar Foto:</label>
                                <input type="file" class="form-control shadow-sm" id="input-foto-evidencia" name="foto_evidencia" accept="image/*" capture="environment" onchange="procesarFotoEvidencia(this)">
                            </div>
                            <div class="col-12 col-md-6 d-flex align-items-center mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary fw-bold" onclick="obtenerGPS()">
                                    <i class="fa-solid fa-location-crosshairs me-1"></i>Vincular Coordenadas GPS
                                </button>
                                <input type="text" class="form-control form-control-sm ms-2 shadow-sm" id="coordenadas" name="coordenadas_gps" placeholder="Lat, Long" readonly>
                            </div>
                            <div class="contenedor-preview-foto text-center mt-3" style="display: none;">
                                <img id="preview-foto-evidencia" class="img-fluid rounded border shadow-sm" src="" alt="Vista previa" style="max-height: 250px; object-fit: contain;"/>
                                <div class="mt-2"><button type="button" class="btn btn-sm btn-outline-danger fw-bold" onclick="eliminarFotoEvidencia()"><i class="fa-solid fa-trash-alt me-1"></i> Eliminar Foto</button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="foto_evidencia_b64" id="foto_evidencia_b64">

                <!-- BOTONES DE ACCIÓN -->
                <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="030">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
                    </button>
                    <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="030">
                        <i class="fa-solid fa-file-pdf me-2"></i>Exportar Documento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const datosEdicion = <?php echo json_encode($registro_data ?? []); ?>;

function cargarDatosEdicion() {
    if (!datosEdicion || Object.keys(datosEdicion).length === 0) return;
    for (const key in datosEdicion) {
        const el = document.querySelector(`[name="${key}"]`);
        if (el) {
            if (el.type === 'checkbox') el.checked = datosEdicion[key] === 'SI';
            else el.value = datosEdicion[key];
        }
    }
    if (datosEdicion.firma_inspector_1) {
        const img = new Image(); img.src = datosEdicion.firma_inspector_1;
        img.onload = () => { const canvas = document.getElementById('canvasInspector1'); if (canvas) canvas.getContext('2d').drawImage(img, 0, 0); };
    }
    if (datosEdicion.firma_propietario) {
        const img2 = new Image(); img2.src = datosEdicion.firma_propietario;
        img2.onload = () => { const canvas2 = document.getElementById('canvasPropietario'); if (canvas2) canvas2.getContext('2d').drawImage(img2, 0, 0); };
    }
    calcularEstadisticas();
}

function calcularEstadisticas() {
    let acumuladoGlobal = 0;
    let totalItemsGlobal = 0;

    // Calcular por cada uno de los 5 bloques
    for (let b = 1; b <= 5; b++) {
        const selectsBloque = document.querySelectorAll(`.bloque-${b}`);
        let favs = 0, ars = 0, is = 0;
        let acumuladoBloque = 0;
        let totalBloque = selectsBloque.length;

        selectsBloque.forEach(sel => {
            totalItemsGlobal++;
            if (sel.value === 'A') {
                favs++;
                acumuladoBloque += 1;
                acumuladoGlobal += 1;
            } else if (sel.value === 'AR') {
                ars++;
                acumuladoBloque += 0.5;
                acumuladoGlobal += 0.5;
            } else if (sel.value === 'I') {
                is++;
                acumuladoBloque += 0;
                acumuladoGlobal += 0;
            }
        });

        let pctBloque = totalBloque > 0 ? ((acumuladoBloque / totalBloque) * 100).toFixed(1) : 0;

        // Actualizar UI del bloque
        if(document.getElementById(`b${b}_fav`)) document.getElementById(`b${b}_fav`).textContent = favs;
        if(document.getElementById(`b${b}_ar`)) document.getElementById(`b${b}_ar`).textContent = ars;
        if(document.getElementById(`b${b}_i`)) document.getElementById(`b${b}_i`).textContent = is;
        if(document.getElementById(`b${b}_pct`)) document.getElementById(`b${b}_pct`).textContent = pctBloque + '%';
    }

    // Porcentaje Global
    let porcentajeGlobal = totalItemsGlobal > 0 ? ((acumuladoGlobal / totalItemsGlobal) * 100).toFixed(1) : 0;
    document.getElementById('porcentaje_global_030').value = porcentajeGlobal + '%';

    const selectConcepto = document.getElementById('concepto_sanitario_030');
    if (porcentajeGlobal >= 90) selectConcepto.value = 'FAVORABLE';
    else if (porcentajeGlobal >= 60) selectConcepto.value = 'FAVORABLE CON REQUERIMIENTOS';
    else selectConcepto.value = 'DESFAVORABLE';
}

document.addEventListener('change', e => {
    if (e.target.classList.contains('calif-item')) {
        calcularEstadisticas();
    }
});

function obtenerGPS() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            document.getElementById('coordenadas').value = position.coords.latitude.toFixed(6) + ", " + position.coords.longitude.toFixed(6);
        }, () => alert("No se pudo obtener la ubicación GPS."));
    }
}

async function guardarBorrador24h(esExportacion = false) {
    const form = document.getElementById('formActa030');
    const canvasInsp = document.getElementById('canvasInspector1');
    const canvasProp = document.getElementById('canvasPropietario');
    if (canvasInsp) document.getElementById('inputFirmaInspector1').value = canvasInsp.toDataURL('image/png');
    if (canvasProp) document.getElementById('inputFirmaPropietario').value = canvasProp.toDataURL('image/png');

    const formData = new FormData(form);
    const dataObj = {};
    formData.forEach((value, key) => { dataObj[key] = value; });

    if (dataObj['foto_evidencia_b64'] && dataObj['foto_evidencia_b64'].length > 800000) {
        await new Promise((resolve) => {
            const img = new Image();
            img.src = dataObj['foto_evidencia_b64'];
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = 800;
                canvas.height = (img.height * 800) / img.width;
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                dataObj['foto_evidencia_b64'] = canvas.toDataURL('image/webp', 0.7);
                resolve();
            };
            img.onerror = () => resolve();
        });
    }

    const payload = {
        id: dataObj.id || null,
        formato: 'ft-gsa-030',
        tipo_formato: 'ft-gsa-030',
        acta_numero: dataObj.acta_numero_030 || '0001',
        nombre_establecimiento: dataObj.nombre_comercial_030 || 'Establecimiento',
        nombre_inspector: dataObj.insp1_nombre || 'Inspector ETS',
        calificacion_total: dataObj.porcentaje_global_030 || '0%',
        fecha_visita: dataObj.fecha_apertura || new Date().toISOString().split('T')[0],
        datos_json: JSON.stringify(dataObj)
    };

    try {
        const response = await fetch('../guardar_inspeccion_unificado.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const resultado = await response.json();
        if (resultado.success && !esExportacion) {
            alert('¡Acta FT-GSA-030 guardada exitosamente en el panel!');
            window.location.href = '../OBSSanidad.php?modulo=home';
        }
    } catch (error) {
        console.error('Error de red:', error);
    }
}

function configurarCanvas(idCanvas) {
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

function procesarFotoEvidencia(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = new Image();
            img.src = e.target.result;
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = 800;
                canvas.height = (img.height * 800) / img.width;
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                const webpData = canvas.toDataURL('image/webp', 0.75);
                document.getElementById('preview-foto-evidencia').src = webpData;
                document.getElementById('foto_evidencia_b64').value = webpData;
                document.querySelector('.contenedor-preview-foto').style.display = 'block';
            };
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function eliminarFotoEvidencia() {
    document.getElementById('input-foto-evidencia').value = '';
    document.getElementById('foto_evidencia_b64').value = '';
    document.getElementById('preview-foto-evidencia').src = '';
    document.querySelector('.contenedor-preview-foto').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
    configurarCanvas('canvasInspector1');
    configurarCanvas('canvasPropietario');
    cargarDatosEdicion();
    calcularEstadisticas();
});
</script>
<script src="../assets/js/guardar-actas.js"></script>