<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form_ft_gsa_035.php
 * FORMATO: FT-GSA-035 - ACTA DE INSPECCIÓN SANITARIA EXPENDIO DE CARNES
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
    .resumen-bloque { border: 2px dashed #cbd5e1; background-color: #f8fafc; border-radius: 8px; font-size: 0.9rem; }
</style>

<div class="container my-4" id="modulo-formulario-acta-035">
    
    <div class="mb-3">
        <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
        </a>
    </div>

    <div class="card card-formulario-principal mb-5">
        <div class="header-institucional">
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-file-shield me-2"></i>FT-GSA-035: Acta de Inspección Sanitaria - Expendios de Carnes</h3>
            <p class="text-white-50 small mb-3">Ecosistema de Gestión de Sanidad - Código: FT-GSA-035 V: 03</p>
            <span class="badge bg-light text-dark fw-bold px-3 py-2 shadow-sm"><i class="fa-solid fa-building-columns me-1"></i> Alcaldía de El Carmen de Viboral</span>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="../plantillas/plantilla_acta_035_pdf.php" method="POST" id="formActa035" target="_blank" novalidate>
                
                <input type="hidden" name="formato" value="ft-gsa-035">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

                <!-- DATOS GENERALES DE CONTROL -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">Datos Generales de Visita</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Ciudad / Municipio</label>
                            <input type="text" class="form-control shadow-sm" name="ciudad" value="<?php echo htmlspecialchars($registro_data['ciudad'] ?? 'El Carmen de Viboral'); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fecha de Visita</label>
                            <input type="text" class="form-control shadow-sm" name="fecha_visita" value="<?php echo htmlspecialchars($registro_data['fecha_visita'] ?? date('d/m/Y')); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Número de Acta</label>
                            <input type="text" class="form-control shadow-sm" name="acta_numero" value="<?php echo htmlspecialchars($registro_data['acta_numero'] ?? '0001'); ?>">
                        </div>
                    </div>
                </div>

                <!-- 1. INFORMACIÓN GENERAL -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">1. Identificación del Establecimiento</h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Razón Social</label>
                            <input type="text" class="form-control shadow-sm" name="razon_social" placeholder="Razón social" value="<?php echo htmlspecialchars($registro_data['razon_social'] ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Cédula / NIT</label>
                            <input type="text" class="form-control shadow-sm" name="cedula_nit" placeholder="Número de identificación" value="<?php echo htmlspecialchars($registro_data['cedula_nit'] ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Número de Inscripción</label>
                            <input type="text" class="form-control shadow-sm" name="numero_inscripcion" placeholder="Inscripción sanitaria" value="<?php echo htmlspecialchars($registro_data['numero_inscripcion'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Nombre Comercial *</label>
                            <input type="text" class="form-control shadow-sm" name="nombre_comercial" required placeholder="Nombre comercial" value="<?php echo htmlspecialchars($registro_data['nombre_comercial'] ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Dirección *</label>
                            <input type="text" class="form-control shadow-sm" name="direccion" required placeholder="Dirección exacta" value="<?php echo htmlspecialchars($registro_data['direccion'] ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Matrícula Mercantil</label>
                            <input type="text" class="form-control shadow-sm" name="matricula_mercantil" placeholder="Matrícula mercantil" value="<?php echo htmlspecialchars($registro_data['matricula_mercantil'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Departamento</label>
                            <input type="text" class="form-control shadow-sm" name="departamento" value="<?php echo htmlspecialchars($registro_data['departamento'] ?? 'Antioquia'); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Municipio</label>
                            <input type="text" class="form-control shadow-sm" name="municipio" value="<?php echo htmlspecialchars($registro_data['municipio'] ?? 'El Carmen de Viboral'); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Teléfonos *</label>
                            <input type="text" class="form-control shadow-sm" name="telefonos" required placeholder="Teléfonos de contacto" value="<?php echo htmlspecialchars($registro_data['telefonos'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fax</label>
                            <input type="text" class="form-control shadow-sm" name="fax" placeholder="Número de fax" value="<?php echo htmlspecialchars($registro_data['fax'] ?? ''); ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark">Correo Electrónico</label>
                            <input type="email" class="form-control shadow-sm" name="correo_electronico" placeholder="correo@dominio.com" value="<?php echo htmlspecialchars($registro_data['correo_electronico'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Propietario y Documento -->
                    <div class="row g-3 mb-3 border p-3 rounded bg-light">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold text-dark">Nombre del Propietario *</label>
                            <input type="text" class="form-control shadow-sm" name="nombre_propietario" required placeholder="Propietario" value="<?php echo htmlspecialchars($registro_data['nombre_propietario'] ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Tipo Doc. Propietario</label>
                            <select class="form-select shadow-sm" name="tipo_doc_prop">
                                <option value="C.C." <?php echo (($registro_data['tipo_doc_prop'] ?? '') == 'C.C.') ? 'selected' : ''; ?>>C.C.</option>
                                <option value="CE" <?php echo (($registro_data['tipo_doc_prop'] ?? '') == 'CE') ? 'selected' : ''; ?>>CE</option>
                                <option value="NIT" <?php echo (($registro_data['tipo_doc_prop'] ?? '') == 'NIT') ? 'selected' : ''; ?>>NIT</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Número de Documento Propietario</label>
                            <input type="text" class="form-control shadow-sm" name="num_documento_prop" placeholder="Nro documento" value="<?php echo htmlspecialchars($registro_data['num_documento_prop'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Representante Legal y Documento -->
                    <div class="row g-3 mb-3 border p-3 rounded bg-light">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold text-dark">Nombre del Representante Legal</label>
                            <input type="text" class="form-control shadow-sm" name="representante_legal" placeholder="Representante legal" value="<?php echo htmlspecialchars($registro_data['representante_legal'] ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Tipo Doc. Rep. Legal</label>
                            <select class="form-select shadow-sm" name="tipo_doc_rep">
                                <option value="C.C." <?php echo (($registro_data['tipo_doc_rep'] ?? '') == 'C.C.') ? 'selected' : ''; ?>>C.C.</option>
                                <option value="CE" <?php echo (($registro_data['tipo_doc_rep'] ?? '') == 'CE') ? 'selected' : ''; ?>>CE</option>
                                <option value="NIT" <?php echo (($registro_data['tipo_doc_rep'] ?? '') == 'NIT') ? 'selected' : ''; ?>>NIT</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Número de Documento Rep. Legal</label>
                            <input type="text" class="form-control shadow-sm" name="num_documento_rep" placeholder="Nro documento" value="<?php echo htmlspecialchars($registro_data['num_documento_rep'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Dirección de Notificación</label>
                            <input type="text" class="form-control shadow-sm" name="direccion_notificacion" placeholder="Dirección para notificaciones" value="<?php echo htmlspecialchars($registro_data['direccion_notificacion'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Horario y Días de Funcionamiento</label>
                            <input type="text" class="form-control shadow-sm" name="horario_funcionamiento" placeholder="Ej: Lunes a Sábado 8:00 a.m. - 6:00 p.m." value="<?php echo htmlspecialchars($registro_data['horario_funcionamiento'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Número de Trabajadores *</label>
                            <input type="number" class="form-control shadow-sm" name="numero_trabajadores" value="<?php echo htmlspecialchars($registro_data['numero_trabajadores'] ?? '1'); ?>" min="1" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark d-block">Tipo de Productos que Expende:</label>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="checkbox" name="tipo_productos[]" value="Bovina" id="cb_bovina" <?php echo (is_array($registro_data['tipo_productos'] ?? null) && in_array('Bovina', $registro_data['tipo_productos'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cb_bovina">Bovina</label>
                            </div>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="checkbox" name="tipo_productos[]" value="Porcina" id="cb_porcina" <?php echo (is_array($registro_data['tipo_productos'] ?? null) && in_array('Porcina', $registro_data['tipo_productos'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cb_porcina">Porcina</label>
                            </div>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="checkbox" name="tipo_productos[]" value="Aves" id="cb_aves" <?php echo (is_array($registro_data['tipo_productos'] ?? null) && in_array('Aves', $registro_data['tipo_productos'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="cb_aves">Aves</label>
                            </div>
                            <div class="mt-2">
                                <input type="text" class="form-control form-control-sm shadow-sm" name="otras_especies" placeholder="Otras especies (Cual?)" value="<?php echo htmlspecialchars($registro_data['otras_especies'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- NUEVO CAMPO: Expende otro tipo de productos -->
                    <div class="row g-3 border p-3 rounded bg-light mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Expende otro tipo de productos:</label>
                            <select class="form-select shadow-sm" name="expende_otro_tipo">
                                <option value="No" <?php echo (($registro_data['expende_otro_tipo'] ?? 'No') == 'No') ? 'selected' : ''; ?>>No</option>
                                <option value="Si" <?php echo (($registro_data['expende_otro_tipo'] ?? '') == 'Si') ? 'selected' : ''; ?>>Sí</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark">¿Cuál otro tipo de productos?</label>
                            <input type="text" class="form-control shadow-sm" name="expende_otro_cual" placeholder="Especifique si aplica..." value="<?php echo htmlspecialchars($registro_data['expende_otro_cual'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- MOTIVO DE LA VISITA -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-info ps-2">Motivo de la Visita</h5>
                    <div class="row g-3 p-3 border rounded bg-light">
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Programación" id="m1" <?php echo (is_array($registro_data['motivo_visita'] ?? null) && in_array('Programación', $registro_data['motivo_visita'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="m1">Programación</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Solicitud oficial" id="m4" <?php echo (is_array($registro_data['motivo_visita'] ?? null) && in_array('Solicitud oficial', $registro_data['motivo_visita'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="m4">Solicitud oficial</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Solicitud del interesado" id="m2" <?php echo (is_array($registro_data['motivo_visita'] ?? null) && in_array('Solicitud del interesado', $registro_data['motivo_visita'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="m2">Solicitud del interesado</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Evento de interés en salud pública" id="m5" <?php echo (is_array($registro_data['motivo_visita'] ?? null) && in_array('Evento de interés en salud pública', $registro_data['motivo_visita'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="m5">Evento de interés en salud pública</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Asociada a peticiones, quejas y reclamos" id="m3" <?php echo (is_array($registro_data['motivo_visita'] ?? null) && in_array('Asociada a peticiones, quejas y reclamos', $registro_data['motivo_visita'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="m3">P.Q.R.</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Solicitud de práctica de pruebas / procesos sancionatorios admin." id="m6" <?php echo (is_array($registro_data['motivo_visita'] ?? null) && in_array('Solicitud de práctica de pruebas / procesos sancionatorios admin.', $registro_data['motivo_visita'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="m6">Procesos sancionatorios</label>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Otro" id="m_otro" <?php echo (is_array($registro_data['motivo_visita'] ?? null) && in_array('Otro', $registro_data['motivo_visita'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="m_otro">Otro</label>
                            </div>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="motivo_visita_cual" placeholder="Especifique otro motivo..." value="<?php echo htmlspecialchars($registro_data['motivo_visita_cual'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- 2. EVALUACIÓN SANITARIA (BLOQUES 1 AL 6) -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-danger ps-2">2. Evaluación Sanitaria por Bloques</h5>
                    <div class="alert alert-info py-2 small" role="alert">
                        <i class="fa-solid fa-circle-info me-1"></i> Calificación: <strong>A</strong> (Aceptable), <strong>AR</strong> (Aceptable con Requerimiento), <strong>I</strong> (Inaceptable / No Cumple).
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-evaluacion align-middle shadow-sm">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th style="width: 7%;">Ítem</th>
                                    <th style="width: 48%;">Criterio Evaluado (Normativa Sanitaria)</th>
                                    <th style="width: 15%;">Calificación (A / AR / I)</th>
                                    <th style="width: 30%;">Hallazgos / Observaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- BLOQUE 1 (10%) -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold text-dark">1. Edificación e Instalaciones (10%)</td></tr>
                                <?php 
                                $bloque1 = [
                                    '1.1' => 'Localización y diseño.',
                                    '1.2' => 'Condiciones de pisos y paredes.',
                                    '1.3' => 'Techos, iluminación y ventilación.',
                                    '1.4' => 'Instalaciones sanitarias.',
                                    '1.5' => 'Programa de Mantenimiento de Instalaciones.'
                                ];
                                foreach($bloque1 as $it => $desc): 
                                ?>
                                <tr class="row-eval" data-bloque="1">
                                    <td class="text-center fw-bold"><?php echo $it; ?></td>
                                    <td><?php echo $desc; ?></td>
                                    <td>
                                        <select class="form-select form-select-sm shadow-sm select-calificacion" name="item[<?php echo $it; ?>]" data-bloque="1">
                                            <option value="A" <?php echo (($registro_data['item'][$it] ?? '') == 'A') ? 'selected' : ''; ?>>Aceptable (A)</option>
                                            <option value="AR" <?php echo (($registro_data['item'][$it] ?? '') == 'AR') ? 'selected' : ''; ?>>Aceptable c/Req (AR)</option>
                                            <option value="I" <?php echo (($registro_data['item'][$it] ?? '') == 'I') ? 'selected' : ''; ?>>Inaceptable (I)</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm shadow-sm" name="hallazgos[<?php echo $it; ?>]" placeholder="Describir hallazgo..." value="<?php echo htmlspecialchars($registro_data['hallazgos'][$it] ?? ''); ?>"></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="resumen-bloque p-2 d-flex justify-content-around align-items-center text-dark fw-semibold">
                                            <span>Favorables (A): <strong class="text-success" id="count-A-1">0</strong></span>
                                            <span>Requerimientos (AR): <strong class="text-warning" id="count-AR-1">0</strong></span>
                                            <span>Desfavorables (I): <strong class="text-danger" id="count-I-1">0</strong></span>
                                            <span>% Bloque (10%): <strong class="text-primary" id="pct-bloque-1">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 2 (12%) -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold text-dark">2. Equipos y Utensilios (12%)</td></tr>
                                <?php 
                                $bloque2 = [
                                    '2.1' => 'Condiciones de equipos y utensilios.',
                                    '2.2' => 'Condiciones de los equipos de conservación (frío).',
                                    '2.3' => 'Programa de Mantenimiento de Equipos y Utensilios.'
                                ];
                                foreach($bloque2 as $it => $desc): 
                                ?>
                                <tr class="row-eval" data-bloque="2">
                                    <td class="text-center fw-bold"><?php echo $it; ?></td>
                                    <td><?php echo $desc; ?></td>
                                    <td>
                                        <select class="form-select form-select-sm shadow-sm select-calificacion" name="item[<?php echo $it; ?>]" data-bloque="2">
                                            <option value="A" <?php echo (($registro_data['item'][$it] ?? '') == 'A') ? 'selected' : ''; ?>>Aceptable (A)</option>
                                            <option value="AR" <?php echo (($registro_data['item'][$it] ?? '') == 'AR') ? 'selected' : ''; ?>>Aceptable c/Req (AR)</option>
                                            <option value="I" <?php echo (($registro_data['item'][$it] ?? '') == 'I') ? 'selected' : ''; ?>>Inaceptable (I)</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm shadow-sm" name="hallazgos[<?php echo $it; ?>]" placeholder="Describir hallazgo..." value="<?php echo htmlspecialchars($registro_data['hallazgos'][$it] ?? ''); ?>"></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="resumen-bloque p-2 d-flex justify-content-around align-items-center text-dark fw-semibold">
                                            <span>Favorables (A): <strong class="text-success" id="count-A-2">0</strong></span>
                                            <span>Requerimientos (AR): <strong class="text-warning" id="count-AR-2">0</strong></span>
                                            <span>Desfavorables (I): <strong class="text-danger" id="count-I-2">0</strong></span>
                                            <span>% Bloque (12%): <strong class="text-primary" id="pct-bloque-2">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 3 (22%) -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold text-dark">3. Personal Manipulador de Alimentos (22%)</td></tr>
                                <?php 
                                $bloque3 = [
                                    '3.1' => 'Estado de salud (signos/lesiones).',
                                    '3.2' => 'Reconocimiento médico / certificado.',
                                    '3.3' => 'Prácticas higiénicas y hábitos.',
                                    '3.4' => 'Dotación personal (vestimenta de trabajo).',
                                    '3.5' => 'Educación y Capacitación en manipulación.'
                                ];
                                foreach($bloque3 as $it => $desc): 
                                ?>
                                <tr class="row-eval" data-bloque="3">
                                    <td class="text-center fw-bold"><?php echo $it; ?></td>
                                    <td><?php echo $desc; ?></td>
                                    <td>
                                        <select class="form-select form-select-sm shadow-sm select-calificacion" name="item[<?php echo $it; ?>]" data-bloque="3">
                                            <option value="A" <?php echo (($registro_data['item'][$it] ?? '') == 'A') ? 'selected' : ''; ?>>Aceptable (A)</option>
                                            <option value="AR" <?php echo (($registro_data['item'][$it] ?? '') == 'AR') ? 'selected' : ''; ?>>Aceptable c/Req (AR)</option>
                                            <option value="I" <?php echo (($registro_data['item'][$it] ?? '') == 'I') ? 'selected' : ''; ?>>Inaceptable (I)</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm shadow-sm" name="hallazgos[<?php echo $it; ?>]" placeholder="Describir hallazgo..." value="<?php echo htmlspecialchars($registro_data['hallazgos'][$it] ?? ''); ?>"></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="resumen-bloque p-2 d-flex justify-content-around align-items-center text-dark fw-semibold">
                                            <span>Favorables (A): <strong class="text-success" id="count-A-3">0</strong></span>
                                            <span>Requerimientos (AR): <strong class="text-warning" id="count-AR-3">0</strong></span>
                                            <span>Desfavorables (I): <strong class="text-danger" id="count-I-3">0</strong></span>
                                            <span>% Bloque (22%): <strong class="text-primary" id="pct-bloque-3">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 4 (24%) -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold text-dark">4. Requisitos Higiénicos (24%)</td></tr>
                                <?php 
                                $bloque4 = [
                                    '4.1' => 'Recepción de materia prima (cárnicos).',
                                    '4.2' => 'Operaciones de preparación y procesamiento.',
                                    '4.3' => 'Empaque y etiquetado.',
                                    '4.4' => 'Manejo de temperaturas (cadena de frío).',
                                    '4.5' => 'Condiciones de almacenamiento.'
                                ];
                                foreach($bloque4 as $it => $desc): 
                                ?>
                                <tr class="row-eval" data-bloque="4">
                                    <td class="text-center fw-bold"><?php echo $it; ?></td>
                                    <td><?php echo $desc; ?></td>
                                    <td>
                                        <select class="form-select form-select-sm shadow-sm select-calificacion" name="item[<?php echo $it; ?>]" data-bloque="4">
                                            <option value="A" <?php echo (($registro_data['item'][$it] ?? '') == 'A') ? 'selected' : ''; ?>>Aceptable (A)</option>
                                            <option value="AR" <?php echo (($registro_data['item'][$it] ?? '') == 'AR') ? 'selected' : ''; ?>>Aceptable c/Req (AR)</option>
                                            <option value="I" <?php echo (($registro_data['item'][$it] ?? '') == 'I') ? 'selected' : ''; ?>>Inaceptable (I)</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm shadow-sm" name="hallazgos[<?php echo $it; ?>]" placeholder="Describir hallazgo..." value="<?php echo htmlspecialchars($registro_data['hallazgos'][$it] ?? ''); ?>"></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="resumen-bloque p-2 d-flex justify-content-around align-items-center text-dark fw-semibold">
                                            <span>Favorables (A): <strong class="text-success" id="count-A-4">0</strong></span>
                                            <span>Requerimientos (AR): <strong class="text-warning" id="count-AR-4">0</strong></span>
                                            <span>Desfavorables (I): <strong class="text-danger" id="count-I-4">0</strong></span>
                                            <span>% Bloque (24%): <strong class="text-primary" id="pct-bloque-4">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 5 (28%) -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold text-dark">5. Saneamiento (28%)</td></tr>
                                <?php 
                                $bloque5 = [
                                    '5.1' => 'Suministro y calidad de agua potable.',
                                    '5.2' => 'Residuos líquidos (manejo y vertimientos).',
                                    '5.3' => 'Residuos sólidos (almacenamiento y recolección).',
                                    '5.4' => 'Control integral de plagas (Decreto 1500/2007, Artículo 26: Numeral 1.1.8).',
                                    '5.5' => 'Limpieza y desinfección de áreas, equipos y utensilios.',
                                    '5.6' => 'Soportes documentales de saneamiento.'
                                ];
                                foreach($bloque5 as $it => $desc): 
                                ?>
                                <tr class="row-eval" data-bloque="5">
                                    <td class="text-center fw-bold"><?php echo $it; ?></td>
                                    <td><?php echo $desc; ?></td>
                                    <td>
                                        <select class="form-select form-select-sm shadow-sm select-calificacion" name="item[<?php echo $it; ?>]" data-bloque="5">
                                            <option value="A" <?php echo (($registro_data['item'][$it] ?? '') == 'A') ? 'selected' : ''; ?>>Aceptable (A)</option>
                                            <option value="AR" <?php echo (($registro_data['item'][$it] ?? '') == 'AR') ? 'selected' : ''; ?>>Aceptable c/Req (AR)</option>
                                            <option value="I" <?php echo (($registro_data['item'][$it] ?? '') == 'I') ? 'selected' : ''; ?>>Inaceptable (I)</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm shadow-sm" name="hallazgos[<?php echo $it; ?>]" placeholder="Describir hallazgo..." value="<?php echo htmlspecialchars($registro_data['hallazgos'][$it] ?? ''); ?>"></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="resumen-bloque p-2 d-flex justify-content-around align-items-center text-dark fw-semibold">
                                            <span>Favorables (A): <strong class="text-success" id="count-A-5">0</strong></span>
                                            <span>Requerimientos (AR): <strong class="text-warning" id="count-AR-5">0</strong></span>
                                            <span>Desfavorables (I): <strong class="text-danger" id="count-I-5">0</strong></span>
                                            <span>% Bloque (28%): <strong class="text-primary" id="pct-bloque-5">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- BLOQUE 6 (4%) -->
                                <tr class="table-secondary"><td colspan="4" class="fw-bold text-dark">6. Actividades Secundarias (4%)</td></tr>
                                <?php 
                                $bloque6 = [
                                    '6.1' => 'Condiciones del área y actividades secundarias.'
                                ];
                                foreach($bloque6 as $it => $desc): 
                                ?>
                                <tr class="row-eval" data-bloque="6">
                                    <td class="text-center fw-bold"><?php echo $it; ?></td>
                                    <td><?php echo $desc; ?></td>
                                    <td>
                                        <select class="form-select form-select-sm shadow-sm select-calificacion" name="item[<?php echo $it; ?>]" data-bloque="6">
                                            <option value="A" <?php echo (($registro_data['item'][$it] ?? '') == 'A') ? 'selected' : ''; ?>>Aceptable (A)</option>
                                            <option value="AR" <?php echo (($registro_data['item'][$it] ?? '') == 'AR') ? 'selected' : ''; ?>>Aceptable c/Req (AR)</option>
                                            <option value="I" <?php echo (($registro_data['item'][$it] ?? '') == 'I') ? 'selected' : ''; ?>>Inaceptable (I)</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm shadow-sm" name="hallazgos[<?php echo $it; ?>]" placeholder="Describir hallazgo..." value="<?php echo htmlspecialchars($registro_data['hallazgos'][$it] ?? ''); ?>"></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="4" class="p-2">
                                        <div class="resumen-bloque p-2 d-flex justify-content-around align-items-center text-dark fw-semibold">
                                            <span>Favorables (A): <strong class="text-success" id="count-A-6">0</strong></span>
                                            <span>Requerimientos (AR): <strong class="text-warning" id="count-AR-6">0</strong></span>
                                            <span>Desfavorables (I): <strong class="text-danger" id="count-I-6">0</strong></span>
                                            <span>% Bloque (4%): <strong class="text-primary" id="pct-bloque-6">100.0%</strong></span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. CONCEPTO SANITARIO -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">II. Concepto Sanitario Emitido</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Concepto Sanitario *</label>
                            <select class="form-select shadow-sm" name="concepto_sanitario" id="selectConceptoSanitario" required>
                                <option value="FAVORABLE" <?php echo (($registro_data['concepto_sanitario'] ?? '') == 'FAVORABLE') ? 'selected' : ''; ?>>FAVORABLE (90 - 100%)</option>
                                <option value="FAVORABLE CON REQUERIMIENTOS" <?php echo (($registro_data['concepto_sanitario'] ?? '') == 'FAVORABLE CON REQUERIMIENTOS') ? 'selected' : ''; ?>>FAVORABLE CON REQUERIMIENTOS (60 - 89.9%)</option>
                                <option value="DESFAVORABLE" <?php echo (($registro_data['concepto_sanitario'] ?? '') == 'DESFAVORABLE') ? 'selected' : ''; ?>>DESFAVORABLE (&lt; 59.9%)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Porcentaje de Cumplimiento (%) *</label>
                            <input type="number" step="0.1" class="form-control shadow-sm fw-bold text-primary fs-5" name="porcentaje_cumplimiento" id="inputPorcentajeGlobal" value="<?php echo htmlspecialchars($registro_data['porcentaje_cumplimiento'] ?? '100'); ?>" required readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Plazo de Corrección (Días)</label>
                            <input type="number" class="form-control shadow-sm" name="plazo_dias" placeholder="Máximo 30 días" min="1" max="30" value="<?php echo htmlspecialchars($registro_data['plazo_dias'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- III. RELACIÓN DE MUESTRAS -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-info ps-2">III. Relación de Muestras Tomadas</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Número Total de Muestras Tomadas</label>
                            <input type="number" class="form-control shadow-sm" name="total_muestras" value="<?php echo htmlspecialchars($registro_data['total_muestras'] ?? '0'); ?>" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Número del Acta de Toma de Muestras</label>
                            <input type="text" class="form-control shadow-sm" name="acta_toma_muestras" placeholder="Número de acta asociada" value="<?php echo htmlspecialchars($registro_data['acta_toma_muestras'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- IV & V. REQUERIMIENTOS Y MEDIDAS SANITARIAS -->
                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-success ps-2">IV y V. Requerimientos y Medidas Sanitarias de Seguridad</h5>
                        <div class="p-3 border rounded bg-light">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">IV. Requerimientos Sanitarios (Plazo concedido):</label>
                                <textarea class="form-control shadow-sm" name="requerimientos_sanitarios" rows="2"><?php echo htmlspecialchars($registro_data['requerimientos_sanitarios'] ?? 'Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados en la presente acta.'); ?></textarea>
                            </div>
                            <div class="row g-3 align-items-center">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-dark mb-0">¿Aplica Medida Sanitaria de Seguridad?</label>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select form-select-sm shadow-sm" name="aplica_medida_sanitaria">
                                        <option value="No" <?php echo (($registro_data['aplica_medida_sanitaria'] ?? '') == 'No') ? 'selected' : ''; ?>>No</option>
                                        <option value="Si" <?php echo (($registro_data['aplica_medida_sanitaria'] ?? '') == 'Si') ? 'selected' : ''; ?>>Sí</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control form-control-sm shadow-sm" name="cual_medida_sanitaria" placeholder="¿Cuál? (Ej: Clausura temporal, decomiso, etc.)" value="<?php echo htmlspecialchars($registro_data['cual_medida_sanitaria'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- VI. OBSERVACIONES -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">VI. Observaciones</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Por parte de la autoridad sanitaria:</label>
                            <textarea class="form-control shadow-sm" name="observaciones_autoridad" rows="3" placeholder="Observaciones del inspector..."><?php echo htmlspecialchars($registro_data['observaciones_autoridad'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Por parte del establecimiento:</label>
                            <textarea class="form-control shadow-sm" name="observaciones_establecimiento" rows="3" placeholder="Comentarios del responsable del establecimiento..."><?php echo htmlspecialchars($registro_data['observaciones_establecimiento'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- VII. NOTIFICACIÓN Y FIRMAS DIGITALES -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">VII. Notificación y Firmas del Acta</h5>
                    <div class="alert alert-secondary small py-2">
                        Para constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita.
                    </div>
                    
                    <div class="row g-4">
                        <!-- Funcionario Inspector -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light shadow-sm">
                                <h6 class="fw-bold text-primary mb-2">Por parte de los Funcionarios que realizan la visita</h6>
                                <div class="mb-2">
                                    <input type="text" class="form-control form-control-sm shadow-sm mb-2" name="nombre_inspector" placeholder="Nombre completo del Inspector *" value="<?php echo htmlspecialchars($registro_data['nombre_inspector'] ?? ''); ?>">
                                    <input type="text" class="form-control form-control-sm shadow-sm mb-2" name="cedula_inspector" placeholder="Cédula" value="<?php echo htmlspecialchars($registro_data['cedula_inspector'] ?? ''); ?>">
                                    <input type="text" class="form-control form-control-sm shadow-sm mb-2" name="cargo_inspector" placeholder="Cargo / Institución" value="<?php echo htmlspecialchars($registro_data['cargo_inspector'] ?? ''); ?>">
                                </div>
                                <div class="text-center bg-white p-2 border rounded">
                                    <label class="fw-bold small text-muted d-block mb-1">Firma del Funcionario</label>
                                    <canvas id="canvasInspector" data-nombre-firma="firma_func1" class="bg-white border rounded shadow-inner" width="280" height="100" style="touch-action: none; cursor: crosshair;"></canvas>
                                    <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasInspector')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                    <input type="hidden" name="firma_func1" id="inputFirmaInspector">
                                </div>
                            </div>
                        </div>

                        <!-- Establecimiento / Propietario -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light shadow-sm">
                                <h6 class="fw-bold text-primary mb-2">Por parte del establecimiento</h6>
                                <div class="mb-2">
                                    <input type="text" class="form-control form-control-sm shadow-sm mb-2" name="nombre_representante_atiende" placeholder="Nombre de quien atiende *" value="<?php echo htmlspecialchars($registro_data['nombre_representante_atiende'] ?? ''); ?>">
                                    <input type="text" class="form-control form-control-sm shadow-sm mb-2" name="cedula_propietario" placeholder="Cédula" value="<?php echo htmlspecialchars($registro_data['cedula_propietario'] ?? ''); ?>">
                                    <input type="text" class="form-control form-control-sm shadow-sm mb-2" name="cargo_propietario" placeholder="Cargo (Propietario / Representante)" value="<?php echo htmlspecialchars($registro_data['cargo_propietario'] ?? ''); ?>">
                                </div>
                                <div class="text-center bg-white p-2 border rounded">
                                    <label class="fw-bold small text-muted d-block mb-1">Firma Representante / Atiende</label>
                                    <canvas id="canvasPropietario" data-nombre-firma="firma_est1" class="bg-white border rounded shadow-inner" width="280" height="100" style="touch-action: none; cursor: crosshair;"></canvas>
                                    <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasPropietario')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                    <input type="hidden" name="firma_est1" id="inputFirmaPropietario">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BOTONES DE ACCIÓN UNIFICADOS -->
                <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="035">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
                    </button>
                    <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="035">
                        <i class="fa-solid fa-file-pdf me-2"></i>Exportar Documento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const datosEdicion = <?php echo json_encode($registro_data ?? []); ?>;

// Ponderaciones oficiales por bloque para FT-GSA-035 (Suma total = 100%)
const ponderacionesBloques = {
    1: 10,
    2: 12,
    3: 22,
    4: 24,
    5: 28,
    6: 4
};

function calcularTotalesYBloques() {
    let porcentajeGlobal = 0;

    for (let b = 1; b <= 6; b++) {
        const selects = document.querySelectorAll(`.select-calificacion[data-bloque="${b}"]`);
        let countA = 0, countAR = 0, countI = 0;
        let totalItemsEnBloque = selects.length;

        selects.forEach(sel => {
            if (sel.value === 'A') countA++;
            else if (sel.value === 'AR') countAR++;
            else if (sel.value === 'I') countI++;
        });

        document.getElementById(`count-A-${b}`).textContent = countA;
        document.getElementById(`count-AR-${b}`).textContent = countAR;
        document.getElementById(`count-I-${b}`).textContent = countI;

        let puntajeBloqueParcial = 0;
        if (totalItemsEnBloque > 0) {
            let sumaPuntosItems = (countA * 1.0) + (countAR * 0.5) + (countI * 0.0);
            puntajeBloqueParcial = (sumaPuntosItems / totalItemsEnBloque) * ponderacionesBloques[b];
        }

        document.getElementById(`pct-bloque-${b}`).textContent = puntajeBloqueParcial.toFixed(1) + '%';
        porcentajeGlobal += puntajeBloqueParcial;
    }

    const inputGlobal = document.getElementById('inputPorcentajeGlobal');
    if (inputGlobal) {
        inputGlobal.value = porcentajeGlobal.toFixed(1);
    }

    const selectConcepto = document.getElementById('selectConceptoSanitario');
    if (selectConcepto) {
        if (porcentajeGlobal >= 90) {
            selectConcepto.value = 'FAVORABLE';
        } else if (porcentajeGlobal >= 60) {
            selectConcepto.value = 'FAVORABLE CON REQUERIMIENTOS';
        } else {
            selectConcepto.value = 'DESFAVORABLE';
        }
    }
}

function cargarDatosEdicion() {
    if (!datosEdicion || Object.keys(datosEdicion).length === 0) {
        calcularTotalesYBloques();
        return;
    }
    for (const key in datosEdicion) {
        if (key === 'item' && typeof datosEdicion[key] === 'object') {
            for (const itKey in datosEdicion.item) {
                const el = document.querySelector(`[name="item[${itKey}]"]`);
                if (el) el.value = datosEdicion.item[itKey];
            }
        } else if (key === 'hallazgos' && typeof datosEdicion[key] === 'object') {
            for (const hKey in datosEdicion.hallazgos) {
                const el = document.querySelector(`[name="hallazgos[${hKey}]"]`);
                if (el) el.value = datosEdicion.hallazgos[hKey];
            }
        } else if (key === 'motivo_visita' && Array.isArray(datosEdicion[key])) {
            datosEdicion[key].forEach(val => {
                const el = document.querySelector(`input[name="motivo_visita[]"][value="${val}"]`);
                if (el) el.checked = true;
            });
        } else if (key === 'tipo_productos' && Array.isArray(datosEdicion[key])) {
            datosEdicion[key].forEach(val => {
                const el = document.querySelector(`input[name="tipo_productos[]"][value="${val}"]`);
                if (el) el.checked = true;
            });
        } else {
            const el = document.querySelector(`[name="${key}"]`);
            if (el) {
                if (el.type === 'checkbox') {
                    el.checked = Boolean(datosEdicion[key]);
                } else {
                    el.value = datosEdicion[key];
                }
            }
        }
    }

    if (datosEdicion.firma_func1) {
        const img = new Image(); img.src = datosEdicion.firma_func1;
        img.onload = () => { const canvas = document.getElementById('canvasInspector'); if (canvas) canvas.getContext('2d').drawImage(img, 0, 0); };
    }
    if (datosEdicion.firma_est1) {
        const img2 = new Image(); img2.src = datosEdicion.firma_est1;
        img2.onload = () => { const canvas2 = document.getElementById('canvasPropietario'); if (canvas2) canvas2.getContext('2d').drawImage(img2, 0, 0); };
    }

    calcularTotalesYBloques();
}

async function guardarBorrador24h(esExportacion = false) {
    const form = document.getElementById('formActa035');
    const canvasInsp = document.getElementById('canvasInspector');
    const canvasProp = document.getElementById('canvasPropietario');
    if (canvasInsp) document.getElementById('inputFirmaInspector').value = canvasInsp.toDataURL('image/png');
    if (canvasProp) document.getElementById('inputFirmaPropietario').value = canvasProp.toDataURL('image/png');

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
        formato: 'ft-gsa-035',
        tipo_formato: 'ft-gsa-035',
        acta_numero: dataObj.acta_numero || ('035-' + new Date().toISOString().slice(0,10).replace(/-/g,'')),
        nombre_establecimiento: dataObj.nombre_comercial || dataObj.nombre_propietario || 'Expendio Cárnico',
        nombre_inspector: dataObj.nombre_inspector || 'Inspector de Sanidad',
        calificacion_total: dataObj.porcentaje_cumplimiento ? dataObj.porcentaje_cumplimiento + '%' : '100%',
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
        if (resultado.success && !esExportacion) {
            alert('¡Acta FT-GSA-035 guardada correctamente!');
            window.location.href = '../OBSSanidad.php?modulo=home';
        }
    } catch (error) {
        console.error('Error de red al guardar:', error);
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

document.addEventListener('DOMContentLoaded', () => {
    configurarCanvas('canvasInspector');
    configurarCanvas('canvasPropietario');
    
    document.querySelectorAll('.select-calificacion').forEach(sel => {
        sel.addEventListener('change', calcularTotalesYBloques);
    });

    cargarDatosEdicion();
});
</script>
<script src="../assets/js/guardar-actas.js"></script>