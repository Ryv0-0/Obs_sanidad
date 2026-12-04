<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-027.php
 * FORMATO: FT-GSA-027 - ACTA DE LEVANTAMIENTO DE MEDIDA SANITARIA DE SEGURIDAD
 */

$id_edicion =$_GET['id'] ?? null;
$registro_data = null;

if ($id_edicion && isset($pdo)) {
    $stmt =$pdo->prepare("SELECT * FROM actas_inspeccion WHERE id = :id");
    $stmt->execute([':id' =>$id_edicion]);
    $row =$stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $registro_data = json_decode($row['datos_json'], true);
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
    .blockquote-custom { background-color: #f8f9fa; border-left: 4px solid #198754; }
    .header-institucional { background-color: #0b2545; color: white; border-top-left-radius: 12px; border-top-right-radius: 12px; padding: 30px; }
    .card-formulario-principal { border-radius: 12px; border: none; box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08); overflow: hidden; background-color: #ffffff; }
</style>

<div class="container my-4" id="modulo-formulario-acta-027">
    
    <div class="mb-3">
        <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
        </a>
    </div>

    <div class="card card-formulario-principal mb-5">
        <div class="header-institucional">
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-lock-open me-2"></i>FT-GSA-027: Acta de Levantamiento de Medida Sanitaria</h3>
            <p class="text-white-50 small mb-3">Ecosistema de Gestión de Sanidad - Código: FT-GSA-027 V: 1</p>
            <span class="badge bg-light text-dark fw-bold px-3 py-2 shadow-sm"><i class="fa-solid fa-building-columns me-1"></i> Alcaldía de El Carmen de Viboral</span>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="../plantillas/plantilla_acta_027_pdf.php" method="POST" id="formActa027" target="_blank" novalidate>
                
                <input type="hidden" name="formato" value="ft-gsa-027">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

                <!-- 1. APERTURA Y UBICACIÓN TEMPORAL -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-success ps-2">1. Apertura y Ubicación Temporal</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Lugar / Municipio *</label>
                            <input type="text" class="form-control shadow-sm" name="municipio_027" value="El Carmen de Viboral" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fecha de la Diligencia *</label>
                            <input type="date" class="form-control shadow-sm" name="fecha_apertura" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Funcionarios / Contratistas ETS Intervinientes *</label>
                            <input type="text" class="form-control shadow-sm" name="funcionarios_ets_nombres" required placeholder="Nombres del equipo técnico">
                        </div>
                    </div>
                </div>

                <!-- 2. DATOS DEL ESTABLECIMIENTO -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">2. Datos del Establecimiento e Instalaciones</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Razón Social y/o Nombre Comercial *</label>
                            <input type="text" class="form-control shadow-sm" name="establecimiento_027" required placeholder="Nombre comercial">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Actividad Económica *</label>
                            <input type="text" class="form-control shadow-sm" name="actividad_027" required placeholder="Ej: Expendio de carnes, restaurante...">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark">Dirección Exacta *</label>
                            <input type="text" class="form-control shadow-sm" name="direccion_027" required placeholder="Ej: Carrera 30 # 24-12">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Teléfono</label>
                            <input type="tel" class="form-control shadow-sm" name="telefono_027" placeholder="Ej: 6045551234">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Representante Legal / Propietario *</label>
                            <input type="text" class="form-control shadow-sm" name="propietario_027" required placeholder="Nombre completo">
                        </div>
                    </div>
                </div>

                <!-- 3. DETALLE DE LA MEDIDA A LEVANTAR -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">3. Detalle de la Medida y Motivación</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Medida Sanitaria Consistente en (Ej: Clausura total, suspensión...) *</label>
                            <input type="text" class="form-control shadow-sm" name="medida_consistente_027" required placeholder="Describa la medida originaria">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Aplicada al establecimiento (o producto) denominado: *</label>
                            <input type="text" class="form-control shadow-sm" name="objeto_denominado_027" required placeholder="Nombre específico del establecimiento u objeto">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Número de Acta de Medida Sanitaria Previa *</label>
                            <input type="text" class="form-control shadow-sm" name="acta_aplicacion_ref_027" required placeholder="Ej: AMS-2026-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fecha de Imposición de la Medida *</label>
                            <input type="date" class="form-control shadow-sm" name="fecha_aplicacion_ref_027" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Ubicación / Dirección Citada *</label>
                            <input type="text" class="form-control shadow-sm" name="ubicacion_acta_ref_027" required placeholder="Dirección de la medida original">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-success"><i class="fa-solid fa-circle-check me-1"></i>Se procede al levantamiento de la Medida Sanitaria, motivado en: *</label>
                            <textarea class="form-control shadow-sm" name="motivacion_levantamiento_027" rows="3" required placeholder="Describa detalladamente cómo se subsanaron las irregularidades y causas que originaron la medida..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Normatividad Especializada Expedida por MinSalud (Fundamento Legal): *</label>
                            <input type="text" class="form-control shadow-sm" name="normatividad_especial_027" required value="Resolución 1229 de 2013 / Ley 09 de 1979" placeholder="Normativa aplicable">
                        </div>
                    </div>
                </div>

                <!-- 4. FIRMAS OFICIALES MÚLTIPLES -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">4. Legalización y Firmas Colectivas</h5>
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
                                <label class="fw-bold small text-primary d-block mb-1">Firma Funcionario ETS 2 (Opcional)</label>
                                <canvas id="canvasInspector2" class="bg-white border rounded shadow-inner" width="260" height="90" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.7rem;" onclick="limpiarCanvas('canvasInspector2')">Limpiar</button></div>
                                <input type="hidden" name="firma_inspector_2" id="inputFirmaInspector2">
                            </div>
                            <div class="row g-1 mt-1">
                                <div class="col-6"><input type="text" class="form-control form-control-sm" name="insp2_nombre" placeholder="Nombre"></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="insp2_cc" placeholder="C.C."></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="insp2_cargo" placeholder="Cargo"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-success d-block mb-1">Firma Responsable / Propietario</label>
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

                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-secondary d-block mb-1">Firma Testigo (Opcional)</label>
                                <canvas id="canvasTestigo" class="bg-white border rounded shadow-inner" width="260" height="90" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.7rem;" onclick="limpiarCanvas('canvasTestigo')">Limpiar</button></div>
                                <input type="hidden" name="firma_testigo" id="inputFirmaTestigo">
                            </div>
                            <div class="row g-1 mt-1">
                                <div class="col-6"><input type="text" class="form-control form-control-sm" name="testigo_nombre" placeholder="Nombre"></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="testigo_cc" placeholder="C.C."></div>
                                <div class="col-3"><input type="text" class="form-control form-control-sm" name="testigo_cargo" placeholder="Cargo"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
                <div class="col-12 my-3">
                    <div class="card border-primary shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
                            <i class="fa-solid fa-camera me-2"></i> Evidencia Fotográfica de Subsanación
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
                    <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="027">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
                    </button>
                    <button type="button" class="btn btn-success px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="027">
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
        if (el) el.value = datosEdicion[key];
    }
    
    const mapFirmas = {
        'firma_inspector_1': 'canvasInspector1',
        'firma_inspector_2': 'canvasInspector2',
        'firma_propietario': 'canvasPropietario',
        'firma_testigo': 'canvasTestigo'
    };
    for (const [key, canvasId] of Object.entries(mapFirmas)) {
        if (datosEdicion[key]) {
            const img = new Image(); img.src = datosEdicion[key];
            img.onload = () => { const canvas = document.getElementById(canvasId); if (canvas) canvas.getContext('2d').drawImage(img, 0, 0); };
        }
    }
}

function obtenerGPS() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            document.getElementById('coordenadas').value = position.coords.latitude.toFixed(6) + ", " + position.coords.longitude.toFixed(6);
        }, () => alert("No se pudo obtener la ubicación GPS."));
    }
}

async function guardarBorrador24h(esExportacion = false) {
    const form = document.getElementById('formActa027');
    
    // Capturar todas las firmas en los canvases
    const canvases = { 'inputFirmaInspector1': 'canvasInspector1', 'inputFirmaInspector2': 'canvasInspector2', 'inputFirmaPropietario': 'canvasPropietario', 'inputFirmaTestigo': 'canvasTestigo' };
    for (const [inputId, canvasId] of Object.entries(canvases)) {
        const cv = document.getElementById(canvasId);
        const inp = document.getElementById(inputId);
        if (cv && inp) inp.value = cv.toDataURL('image/png');
    }

    const formData = new FormData(form);
    const dataObj = {};
    formData.forEach((value, key) => { dataObj[key] = value; });

    // Comprimir la imagen adjunta o reducir peso si es excesivamente grande para evitar error de packet en MySQL
    if (dataObj['foto_evidencia_b64'] && dataObj['foto_evidencia_b64'].length > 800000) {
        // Reducir dimensiones de la imagen en base64 si supera aprox 800KB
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
        formato: 'ft-gsa-027',
        tipo_formato: 'ft-gsa-027',
        acta_numero: dataObj.acta_aplicacion_ref_027 || '0001',
        nombre_establecimiento: dataObj.establecimiento_027 || 'Establecimiento',
        nombre_inspector: dataObj.insp1_nombre || 'Inspector de Sanidad',
        calificacion_total: 'N/A',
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
            alert('¡Acta de Levantamiento guardada exitosamente en el panel principal!');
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
    ['canvasInspector1', 'canvasInspector2', 'canvasPropietario', 'canvasTestigo'].forEach(configurarCanvas);
    cargarDatosEdicion();
});
</script>
<script src="../assets/js/guardar-actas.js"></script>