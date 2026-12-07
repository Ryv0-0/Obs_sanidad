<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/csrf.php';

$pageTitle = 'Historial de actas';

$pdo = db();
$buscar = trim((string)($_GET['buscar'] ?? ''));
$estado = trim((string)($_GET['estado'] ?? ''));

$where = [
    'anexo_de_acta_id IS NULL',
    '(grupo_anexo_clave IS NULL OR grupo_anexo_clave NOT LIKE :anexo_establecimiento)',
];
$params = [':anexo_establecimiento' => 'anexo-establecimiento:%'];

if ($buscar !== '') {
    $where[] = '(acta_numero LIKE :a OR establecimiento LIKE :b OR inspector LIKE :c)';
    $termino = '%' . $buscar . '%';
    $params[':a'] = $termino;
    $params[':b'] = $termino;
    $params[':c'] = $termino;
}

if (in_array($estado, ['borrador', 'completada', 'anulada'], true)) {
    $where[] = 'estado = :estado';
    $params[':estado'] = $estado;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare(
    "SELECT id, acta_numero, establecimiento, inspector, tipo_formato, establecimiento_id,
            fecha_inspeccion, estado
     FROM actas_inspeccion
     $whereSQL
     ORDER BY id DESC
     LIMIT 200"
);
$stmt->execute($params);
$actas = $stmt->fetchAll();

function historialCodigoFormato(string $formato): string
{
    return preg_match('/(\d{3})/', $formato, $match)
        ? $match[1]
        : str_pad($formato, 3, '0', STR_PAD_LEFT);
}

function historialPdf(string $formato): ?string
{
    $especiales = [
        '024' => 'plantilla_acta_destruccion_024_pdf.php',
        '029' => 'plantilla_acta_rotulado_pdf.php',
    ];

    $archivo = $especiales[$formato]
        ?? 'plantilla_acta_' . $formato . '_pdf.php';

    $rutaFisica = __DIR__ . '/../plantillas/' . $archivo;

    return is_file($rutaFisica) ? 'exportar_acta.php' : null;
}
?>

<section class="actas-modulo historial-page">

    <div class="catalogo-top">
        <div>
            <span class="catalogo-eyebrow">GESTIÓN DOCUMENTAL</span>
            <h2>Historial de actas</h2>
            <p>Consulta, filtra y exporta las actas sanitarias registradas en el sistema.</p>
        </div>

        <a class="catalogo-back" href="actas.php">
            <span aria-hidden="true">←</span> Volver a formatos
        </a>
    </div>

    <form method="get" action="historial_actas.php"
          class="actas-filtros">

        <div>
            <label for="buscar">Buscar acta</label>
            <input
                type="search"
                id="buscar"
                name="buscar"
                placeholder="Número, establecimiento o inspector"
                value="<?= e($buscar) ?>"
            >
        </div>

        <div>
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos los estados</option>
                <option value="borrador" <?= $estado === 'borrador' ? 'selected' : '' ?>>Borrador</option>
                <option value="completada" <?= $estado === 'completada' ? 'selected' : '' ?>>Completada</option>
                <option value="anulada" <?= $estado === 'anulada' ? 'selected' : '' ?>>Anulada</option>
            </select>
        </div>

        <div class="actas-botones-filtro">
            <button type="submit">Buscar</button>
            <a href="historial_actas.php">Limpiar</a>
        </div>
    </form>

    <form id="exportar-historial" method="post" action="exportar_historial.php" class="historial-export-toolbar">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="historial-export-copy">
            <span class="historial-export-icon" aria-hidden="true">▤</span>
            <div>
                <strong>Exportación consolidada</strong>
                <p>Selecciona las actas y genera un único documento con sus plantillas originales.</p>
            </div>
        </div>
        <div class="historial-export-actions">
            <span id="historial-seleccion-count" class="historial-seleccion-count">0 seleccionadas</span>
            <button type="submit" id="historial-exportar-button" class="btn-primary btn-sm" disabled>
                Exportar seleccionadas
            </button>
        </div>
    </form>

    <div class="actas-tabla-contenedor">
        <table class="actas-tabla">
            <thead>
                <tr>
                    <th><input type="checkbox" id="historial-seleccionar-todos" aria-label="Seleccionar todas las actas de esta página"></th>
                    <th>Número</th>
                    <th>Establecimiento</th>
                    <th>Inspector</th>
                    <th>Formato</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$actas): ?>
                    <tr>
                        <td colspan="8" class="actas-vacio">
                            No hay actas registradas con esos criterios.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($actas as $acta): ?>
                        <?php
                        $codigo = historialCodigoFormato((string)$acta['tipo_formato']);
                        $pdf = historialPdf($codigo);
                        $editarUrl = '../formatos/form-ft-gsa-' . $codigo . '.php?id=' . (int)$acta['id'] .
                            '&establecimiento_id=' . (int)($acta['establecimiento_id'] ?? 0) .
                            '&establecimiento=' . rawurlencode((string)$acta['establecimiento']);
                        ?>
                        <tr>
                            <td><input type="checkbox" form="exportar-historial" name="ids[]" value="<?= (int)$acta['id'] ?>" class="historial-seleccion" aria-label="Seleccionar acta <?= e((string)$acta['acta_numero']) ?>"></td>
                            <td><strong><?= e((string)$acta['acta_numero']) ?></strong></td>
                            <td><?= e((string)$acta['establecimiento']) ?></td>
                            <td><?= e((string)$acta['inspector']) ?></td>
                            <td>FT-GSA-<?= e($codigo) ?></td>
                            <td>
                                <?= !empty($acta['fecha_inspeccion'])
                                    ? e(date('d/m/Y', strtotime($acta['fecha_inspeccion'])))
                                    : '—' ?>
                            </td>
                            <td>
                                <span class="estado-acta estado-<?= e((string)$acta['estado']) ?>">
                                    <?= e(ucfirst((string)$acta['estado'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($pdf): ?>
                                    <a href="<?= e($pdf) ?>?id=<?= (int)$acta['id'] ?>"
                                       target="_blank" rel="noopener">
                                        Ver / imprimir PDF
                                    </a>
                                <?php else: ?>
                                    <span>PDF pendiente</span>
                                <?php endif; ?>
                                <div class="saved-format-actions">
                                    <a class="btn-outline btn-sm" href="<?= e($editarUrl) ?>">Editar</a>
                                    <a class="btn-success btn-sm" href="actas.php?anexo_de=<?= (int)$acta['id'] ?>">Anexar formato</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</section>
<script>
(() => {
    const seleccion = Array.from(document.querySelectorAll('.historial-seleccion'));
    const todos = document.getElementById('historial-seleccionar-todos');
    const contador = document.getElementById('historial-seleccion-count');
    const boton = document.getElementById('historial-exportar-button');
    const formulario = document.getElementById('exportar-historial');

    const actualizar = () => {
        const total = seleccion.filter(casilla => casilla.checked).length;
        contador.textContent = `${total} seleccionada${total === 1 ? '' : 's'}`;
        boton.disabled = total === 0;
        todos.checked = seleccion.length > 0 && total === seleccion.length;
        todos.indeterminate = total > 0 && total < seleccion.length;
    };

    todos.addEventListener('change', () => {
        seleccion.forEach(casilla => { casilla.checked = todos.checked; });
        actualizar();
    });
    seleccion.forEach(casilla => casilla.addEventListener('change', actualizar));
    formulario.addEventListener('submit', event => {
        if (!seleccion.some(casilla => casilla.checked)) {
            event.preventDefault();
            return;
        }
        boton.disabled = true;
        boton.textContent = 'Preparando documento…';
    });
    actualizar();
})();
</script>