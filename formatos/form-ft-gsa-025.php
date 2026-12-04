<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-025.php
 * FORMATO: FT-GSA-025 - ANEXO DE DESNATURALIZACIÓN O DESTRUCCIÓN DE PRODUCTOS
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
    .blockquote-custom { background-color: #f8f9fa; border-left: 4px solid #dc3545; }
    .header-institucional { background-color: #0b2545; color: white; border-top-left-radius: 12px; border-top-right-radius: 12px; padding: 30px; }
    .card-formulario-principal { border-radius: 12px; border: none; box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08); overflow: hidden; background-color: #ffffff; }
</style>

<div class="container my-4" id="modulo-formulario-acta-025">
    
    <div class="mb-3">
        <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
        </a>
    </div>

    <div class="card card-formulario-principal mb-5">
        <div class="header-institucional">
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-dumpster-fire me-2"></i>FT-GSA-025: Anexo de Desnaturalización</h3>
            <p class="text-white-50 small mb-3">Ecosistema de Gestión de Sanidad - Código: FT-GSA-025 V: 1</p>
            <span class="badge bg-light text-dark fw-bold px-3 py-2 shadow-sm"><i class="fa-solid fa-building-columns me-1"></i> Alcaldía de El Carmen de Viboral</span>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="../plantillas/plantilla_acta_025_pdf.php" method="POST" id="formActa025" target="_blank" novalidate>
                
                <input type="hidden" name="formato" value="ft-gsa-025">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

                <!-- 1. DATOS GENERALES DE LA MEDIDA -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-danger ps-2">1. Información General y Establecimiento</h5>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label fw-semibold text-dark">Acta de Medida Sanitaria Nro. *</label>
                            <input type="text" class="form-control shadow-sm" name="acta_asociada_025" required placeholder="Ej: AMS-2026-001">
                        </div>
                        <div class="col-md-6 col-lg-8">
                            <label class="form-label fw-semibold text-dark">Nombre del Establecimiento Comercial *</label>
                            <input type="text" class="form-control shadow-sm" name="sitio_nombre" required placeholder="Nombre del establecimiento">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark">Dirección Exacta *</label>
                            <input type="text" class="form-control shadow-sm" name="sitio_direccion" required placeholder="Ej: Carrera 30 # 24-12">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fecha del Procedimiento *</label>
                            <input type="date" class="form-control shadow-sm" name="fecha_apertura" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- 2. DETALLE DE PRODUCTOS E INVENTARIO -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">2. Inventario de Productos a Desnaturalizar</h5>
                    <p class="text-muted small">Agregue cada producto objeto de destrucción indicando su respectivo motivo sanitario.</p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle shadow-sm" id="tabla-productos-025">
                            <thead class="table-light text-center" style="font-size: 0.8rem;">
                                <tr>
                                    <th>Nombre (Producto)</th>
                                    <th>Presentación Comercial</th>
                                    <th>Fecha Vencimiento</th>
                                    <th>Lote</th>
                                    <th>RS / PS / NS</th>
                                    <th>Fabricante</th>
                                    <th>Distribuidor</th>
                                    <th>Cantidad</th>
                                    <th style="width: 50px;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="contenedor-items-025">
                                <tr>
                                    <td><input type="text" class="form-control form-control-sm" name="prod_nombre[]" required placeholder="Producto"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="prod_presentacion[]" required placeholder="Presentación"></td>
                                    <td><input type="date" class="form-control form-control-sm" name="prod_vencimiento[]" required></td>
                                    <td><input type="text" class="form-control form-control-sm" name="prod_lote[]" placeholder="Lote"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="prod_rs[]" placeholder="Registro"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="prod_fabricante[]" placeholder="Fabricante"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="prod_distribuidor[]" placeholder="Distribuidor"></td>
                                    <td><input type="number" class="form-control form-control-sm text-center" name="prod_cantidad[]" min="1" required placeholder="Cant"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFila025(this)"><i class="fa-solid fa-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-success fw-bold shadow-sm" id="btn-agregar-producto-025">
                        <i class="fa-solid fa-plus-circle me-1"></i>Agregar Producto
                    </button>
                    
                    <div class="mt-3">
                        <label class="form-label fw-semibold text-dark">Motivo General / Específico de Destrucción (Aplica para los ítems) *</label>
                        <textarea class="form-control shadow-sm" name="prod_motivo" rows="2" required placeholder="Ej: Productos vencidos, alterados, sin registro sanitario..."></textarea>
                    </div>
                </div>

                <!-- 3. PESO TOTAL -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">3. Balance de Destrucción</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Peso Total de la Desnaturalización *</label>
                            <input type="text" class="form-control shadow-sm" name="peso_total_025" required placeholder="Ej: 45 Kilogramos / Litros">
                        </div>
                    </div>
                </div>

                <blockquote class="blockquote blockquote-custom bg-white p-3 rounded shadow-sm my-4 border">
                    <p class="mb-0 small text-muted font-italic">
                        <strong>NOTA:</strong> En caso que los productos a desnaturalizar no procedan de fábricas de alimentos, diligenciar únicamente los espacios correspondientes a nombre del producto, cantidad y motivo. RS: Registro Sanitario | PS: Permiso Sanitario | NS: Notificación Sanitaria.
                    </p>
                </blockquote>

                <!-- 4. FIRMAS -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">4. Firmas y Notificación</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-primary d-block mb-1">Firma Entidad Territorial de Salud (ETS)</label>
                                <canvas id="canvasInspector" class="bg-white border rounded shadow-inner" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasInspector')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                <input type="hidden" name="firma_inspector" id="inputFirmaInspector">
                            </div>
                            <div class="mt-2">
                                <input type="text" class="form-control form-control-sm shadow-sm" name="nombre_inspector" placeholder="Nombre Funcionario ETS">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-primary d-block mb-1">Firma Notifica por Parte del Establecimiento</label>
                                <canvas id="canvasPropietario" class="bg-white border rounded shadow-inner" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasPropietario')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                <input type="hidden" name="firma_propietario" id="inputFirmaPropietario">
                            </div>
                            <div class="mt-2">
                                <input type="text" class="form-control form-control-sm shadow-sm" name="nombre_establecimiento_atiende" placeholder="Nombre de quien notifica">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
                <div class="col-12 my-3">
                    <div class="card border-primary shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
                            <i class="fa-solid fa-camera me-2"></i> Evidencia Fotográfica del Procedimiento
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
                                <div class="mt-2"><button type="button" class="btn btn-sm btn-outline-danger fw-bold" onclick="eliminarFotoEvidencia(this)"><i class="fa-solid fa-trash-alt me-1"></i> Eliminar Foto</button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="foto_evidencia_b64" id="foto_evidencia_b64">

                <!-- BOTONES DE ACCIÓN -->
                <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="025">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
                    </button>
                    <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="025">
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
        if (key === 'prod_nombre' && Array.isArray(datosEdicion[key])) {
            // Reconstruir tabla de productos si existen múltiples filas
            const contenedor = document.getElementById("contenedor-items-025");
            contenedor.innerHTML = '';
            for (let i = 0; i < datosEdicion.prod_nombre.length; i++) {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><input type="text" class="form-control form-control-sm" name="prod_nombre[]" value="${datosEdicion.prod_nombre[i] || ''}" required></td>
                    <td><input type="text" class="form-control form-control-sm" name="prod_presentacion[]" value="${datosEdicion.prod_presentacion[i] || ''}" required></td>
                    <td><input type="date" class="form-control form-control-sm" name="prod_vencimiento[]" value="${datosEdicion.prod_vencimiento[i] || ''}" required></td>
                    <td><input type="text" class="form-control form-control-sm" name="prod_lote[]" value="${datosEdicion.prod_lote[i] || ''}"></td>
                    <td><input type="text" class="form-control form-control-sm" name="prod_rs[]" value="${datosEdicion.prod_rs[i] || ''}"></td>
                    <td><input type="text" class="form-control form-control-sm" name="prod_fabricante[]" value="${datosEdicion.prod_fabricante[i] || ''}"></td>
                    <td><input type="text" class="form-control form-control-sm" name="prod_distribuidor[]" value="${datosEdicion.prod_distribuidor[i] || ''}"></td>
                    <td><input type="number" class="form-control form-control-sm text-center" name="prod_cantidad[]" value="${datosEdicion.prod_cantidad[i] || ''}" min="1" required></td>
                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFila025(this)"><i class="fa-solid fa-trash"></i></button></td>
                `;
                contenedor.appendChild(tr);
            }
        } else {
            const el = document.querySelector(`[name="${key}"]`);
            if (el) el.value = datosEdicion[key];
        }
    }

    if (datosEdicion.firma_inspector) {
        const img = new Image(); img.src = datosEdicion.firma_inspector;
        img.onload = () => { const canvas = document.getElementById('canvasInspector'); if (canvas) canvas.getContext('2d').drawImage(img, 0, 0); };
    }
    if (datosEdicion.firma_propietario) {
        const img2 = new Image(); img2.src = datosEdicion.firma_propietario;
        img2.onload = () => { const canvas2 = document.getElementById('canvasPropietario'); if (canvas2) canvas2.getContext('2d').drawImage(img2, 0, 0); };
    }
}

document.getElementById("btn-agregar-producto-025").addEventListener("click", function() {
    const contenedor = document.getElementById("contenedor-items-025");
    const nuevaFila = document.createElement("tr");
    nuevaFila.innerHTML = `
        <td><input type="text" class="form-control form-control-sm" name="prod_nombre[]" required placeholder="Producto"></td>
        <td><input type="text" class="form-control form-control-sm" name="prod_presentacion[]" required placeholder="Presentación"></td>
        <td><input type="date" class="form-control form-control-sm" name="prod_vencimiento[]" required></td>
        <td><input type="text" class="form-control form-control-sm" name="prod_lote[]" placeholder="Lote"></td>
        <td><input type="text" class="form-control form-control-sm" name="prod_rs[]" placeholder="Registro"></td>
        <td><input type="text" class="form-control form-control-sm" name="prod_fabricante[]" placeholder="Fabricante"></td>
        <td><input type="text" class="form-control form-control-sm" name="prod_distribuidor[]" placeholder="Distribuidor"></td>
        <td><input type="number" class="form-control form-control-sm text-center" name="prod_cantidad[]" min="1" required placeholder="Cant"></td>
        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFila025(this)"><i class="fa-solid fa-trash"></i></button></td>
    `;
    contenedor.appendChild(nuevaFila);
});

function eliminarFila025(btn) {
    const contenedor = document.getElementById("contenedor-items-025");
    if (contenedor.rows.length > 1) {
        btn.closest("tr").remove();
    } else {
        alert("Debe registrar al menos un producto.");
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
    const form = document.getElementById('formActa025');
    const canvasInsp = document.getElementById('canvasInspector');
    const canvasProp = document.getElementById('canvasPropietario');
    if (canvasInsp) document.getElementById('inputFirmaInspector').value = canvasInsp.toDataURL('image/png');
    if (canvasProp) document.getElementById('inputFirmaPropietario').value = canvasProp.toDataURL('image/png');

    const formData = new FormData(form);
    const dataObj = {};
    formData.forEach((value, key) => {
        if (key.endsWith('[]')) {
            if (!dataObj[key]) dataObj[key] = [];
            dataObj[key].push(value);
        } else {
            dataObj[key] = value;
        }
    });

    const payload = {
        id: dataObj.id || null,
        formato: 'ft-gsa-025',
        tipo_formato: 'ft-gsa-025',
        acta_numero: dataObj.acta_asociada_025 || '0001',
        nombre_establecimiento: dataObj.sitio_nombre || 'Establecimiento',
        nombre_inspector: dataObj.nombre_inspector || 'Inspector de Sanidad',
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
            alert('¡Anexo guardado exitosamente en el panel principal!');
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
            document.getElementById('preview-foto-evidencia').src = e.target.result;
            document.getElementById('foto_evidencia_b64').value = e.target.result;
            document.querySelector('.contenedor-preview-foto').style.display = 'block';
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
    configurarCanvas('canvasInspector');
    configurarCanvas('canvasPropietario');
    cargarDatosEdicion();
});
</script>
<script src="../assets/js/guardar-actas.js"></script>