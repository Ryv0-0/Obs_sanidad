<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../formatos/firmas_pdf.php';

$data = $_POST;
$id = $_GET['id'] ?? ($data['id'] ?? '');
if (empty($data) && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $decoded = json_decode($row['datos_json'], true);
        if (is_array($decoded)) {
            $data = $decoded;
        }
    }
}

$e = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$v = static function (string $key, string $default = '') use ($data): string {
    $value = $data[$key] ?? $default;
    return is_scalar($value) ? (string) $value : '';
};
$fechaVisita = $v('fecha_visita');
$fechaObjeto = DateTime::createFromFormat('!Y-m-d', $fechaVisita);
$fechaImpresion = $fechaObjeto && $fechaObjeto->format('Y-m-d') === $fechaVisita
    ? $fechaObjeto->format('d/m/Y')
    : $fechaVisita;

$criterios = [
    'Descripción clara que no induzca a error sobre la naturaleza o inocuidad.',
    'Ausencia de ilustraciones con propiedades medicinales o preventivas falsas.',
    'Declaración de contenido 100% natural sin aditivos ocultos.',
    'Ausencia de palabras o gráficos que confundan con otro producto.',
    'Nombre que indica la verdadera naturaleza del producto (nombre genérico avalado).',
    'Contiene la lista de ingredientes.',
    'Nombre del producto y contenido neto en la cara principal de exhibición.',
    'Nombre o razón social y dirección del fabricante, envasador o reempacador.',
    'Para producto importado: nombre o razón social y dirección del importador.',
    'Leyendas obligatorias según la normatividad vigente.',
    'Información de lote visible, legible e indeleble con palabra "lote" o letra "L".',
    'Fecha de vencimiento o duración mínima en orden estricto (día, mes y año según corresponda).',
    'Instrucciones para el modo de empleo.',
    'Número de registro sanitario vigente.',
    'Idioma español en rótulo o etiqueta complementaria si está en idioma extranjero.',
    'Declaración de aspartame en la lista de ingredientes, si aplica.',
];
$numeroActa = $v('acta_numero', $v('numero_acta'));
$firmaFuncionario = renderizarFirmaPdf($data, ['firma_funcionario', 'firma_inspector']);
$firmaResponsable = renderizarFirmaPdf($data, ['firma_responsable', 'firma_propietario']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FT-GSA-029 · Verificación sanitaria de rotulado</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 8px; color: #000; line-height: 1.2; margin: 0; padding: 8px; }
        .hoja { max-width: 900px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        th, td { border: 1px solid #000; padding: 4px; vertical-align: middle; }
        .cabecera td { text-align: center; }
        .cabecera img { max-width: 55px; max-height: 45px; object-fit: contain; }
        h1 { margin: 4px 0; font-size: 11px; }
        .codigo { font-size: 8px; font-weight: bold; }
        .seccion { background: #d9d9d9; font-weight: bold; text-align: center; font-size: 8px; padding: 5px; }
        .datos th { width: 18%; background: #d9d9d9; text-align: left; }
        .datos td { width: 32%; min-height: 18px; }
        .aspectos th { background: #d9d9d9; text-align: center; }
        .aspectos th:nth-child(2) { width: 7%; }
        .aspectos th:nth-child(3) { width: 9%; }
        .aspectos th:nth-child(4) { width: 8%; }
        .aspectos th:last-child { width: 26%; }
        .centrado { text-align: center; }
        .firma-tabla { table-layout: fixed; }
        .firma-tabla td { width: 50%; padding: 6px; vertical-align: top; }
        .firma-img { display: block; max-width: 145px; max-height: 42px; object-fit: contain; margin: 0 auto; }
        .firma-linea { height: 38px; border-bottom: 1px solid #000; margin-bottom: 4px; }
        .nota { font-size: 7px; text-align: right; }
        .acciones { margin: 14px; text-align: center; }
        @page { size: letter; margin: 8mm; }
        @media print {
            body { padding: 0; }
            .acciones { display: none; }
            .aspectos tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
<main class="hoja">
    <table class="cabecera">
        <tr>
            <td width="15%"><img src="../img/logo_izq.jpg" alt="Logo Alcaldía"></td>
            <td>
                REPÚBLICA DE COLOMBIA · ANTIOQUIA<br>
                MUNICIPIO DE EL CARMEN DE VIBORAL · SECRETARÍA DE SALUD
                <h1>ACTA DE VERIFICACIÓN SANITARIA DE ROTULADO</h1>
                <div class="codigo">FT-GSA-029 · ANEXO AL ACTA DE VISITA</div>
            </td>
            <td width="15%"><img src="../img/logo_der.jpg" alt="Logo Secretaría de Salud"></td>
        </tr>
    </table>

    <table><tr><td class="seccion" colspan="4">I. ENCABEZADO Y GENERALIDADES</td></tr></table>
    <table class="datos">
        <tr>
            <th>Ciudad / municipio</th><td><?= $e($v('ciudad', 'El Carmen de Viboral')) ?></td>
            <th>Fecha de visita</th><td><?= $e($fechaImpresion) ?></td>
        </tr>
        <tr>
            <th>Número de acta</th><td><?= $e($numeroActa) ?></td>
            <th>Establecimiento</th><td><?= $e($v('establecimiento')) ?></td>
        </tr>
        <tr>
            <th>Producto</th><td><?= $e($v('producto_nombre')) ?></td>
            <th>Marca</th><td><?= $e($v('marca')) ?></td>
        </tr>
        <tr>
            <th>Fabricante / importador</th><td colspan="3"><?= nl2br($e($v('fabricante'))) ?></td>
        </tr>
    </table>

    <table><tr><td class="seccion" colspan="5">II. ASPECTOS A VERIFICAR</td></tr></table>
    <table class="aspectos">
        <thead>
            <tr>
                <th>Requisito sanitario del rotulado</th>
                <th>Cumple</th>
                <th>No cumple</th>
                <th>No aplica</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($criterios as $index => $criterio):
                $numero = $index + 1;
                $valor = (string) ($data["criterio_$numero"] ?? '');
            ?>
                <tr>
                    <td><?= $e($criterio) ?></td>
                    <td class="centrado"><?= $valor === 'C' ? '[X]' : '[ ]' ?></td>
                    <td class="centrado"><?= $valor === 'NC' ? '[X]' : '[ ]' ?></td>
                    <td class="centrado"><?= $valor === 'NA' ? '[X]' : '[ ]' ?></td>
                    <td><?= nl2br($e($v("observacion_$numero"))) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table><tr><td class="seccion" colspan="2">III. NOTIFICACIÓN Y FIRMAS</td></tr></table>
    <table class="firma-tabla">
        <tr>
            <td>
                <div class="centrado"><strong>FUNCIONARIO DE LA ENTIDAD TERRITORIAL</strong></div>
                <?= $firmaFuncionario !== '' ? $firmaFuncionario : '<div class="firma-linea"></div>' ?>
                <div><strong>Nombre:</strong> <?= $e($v('funcionario_nombre')) ?></div>
                <div><strong>Documento:</strong> <?= $e($v('funcionario_documento')) ?></div>
                <div><strong>Cargo:</strong> <?= $e($v('funcionario_cargo')) ?></div>
            </td>
            <td>
                <div class="centrado"><strong>RESPONSABLE DEL ESTABLECIMIENTO</strong></div>
                <?= $firmaResponsable !== '' ? $firmaResponsable : '<div class="firma-linea"></div>' ?>
                <div><strong>Nombre:</strong> <?= $e($v('responsable_nombre')) ?></div>
                <div><strong>Documento:</strong> <?= $e($v('responsable_documento')) ?></div>
                <div><strong>Cargo:</strong> <?= $e($v('responsable_cargo')) ?></div>
            </td>
        </tr>
    </table>
    <p class="nota">FT-GSA-029 · Versión 1 · Marzo de 2026</p>
</main>
<div class="acciones"><button type="button" onclick="window.print()">Imprimir / Guardar PDF</button></div>
<script>window.addEventListener('load', function () { window.print(); });</script>
</body>
</html>
