<?php
declare(strict_types=1);

ob_start();
ini_set('display_errors', '0');
ini_set('html_errors', '0');

set_error_handler(static function (
    int $severity,
    string $message,
    string $file,
    int $line
): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
});

register_shutdown_function(static function (): void {
    $error = error_get_last();
    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
    if (!$error || !in_array($error['type'], $fatalTypes, true)) {
        return;
    }

    error_log(
        'OBS SANIDAD guardar_inspeccion_unificado fatal: ' .
        $error['message'] . ' en ' . $error['file'] . ':' . $error['line']
    );

    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
    }

    echo json_encode([
        'ok' => false,
        'success' => false,
        'mensaje' => 'Error interno al procesar el acta. Consulta el registro de errores de PHP.',
        'message' => 'Error interno al procesar el acta. Consulta el registro de errores de PHP.'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
});

require_once __DIR__ . '/includes/auth.php';

/**
 * OBS SANIDAD
 * Servicio unificado para guardar, editar, consultar el siguiente
 * consecutivo y anular actas de todos los formatos.
 */

header('Content-Type: application/json; charset=utf-8');

/* =========================================================
   1. RESPUESTAS JSON
   ========================================================= */

function responder(
    bool $correcto,
    string $mensaje,
    array $datos = [],
    int $codigo = 200
): void {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    http_response_code($codigo);

    echo json_encode(
        array_merge(
            [
                'ok'      => $correcto,
                'success' => $correcto,
                'mensaje' => $mensaje,
                'message' => $mensaje
            ],
            $datos
        ),
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

/* =========================================================
   2. LECTURA DE DATOS
   ========================================================= */

function obtenerDatosEntrada(): array
{
    $tipoContenido = strtolower((string)($_SERVER['CONTENT_TYPE'] ?? ''));
    if (strpos($tipoContenido, 'application/json') === false) {
        return $_POST;
    }

    $contenido = file_get_contents('php://input');
    $json = json_decode($contenido ?: '', true);

    if (is_array($json)) {
        return $json;
    }

    return $_POST;
}

function primerValor(array $datos, array $claves, $predeterminado = null)
{
    foreach ($claves as $clave) {
        if (
            array_key_exists($clave, $datos) &&
            $datos[$clave] !== null &&
            $datos[$clave] !== ''
        ) {
            return $datos[$clave];
        }
    }

    return $predeterminado;
}

function extraerCoordenadas(array $datos): array
{
    $latitud = primerValor($datos, ['latitud', 'latitude', 'gps_latitud', 'lat']);
    $longitud = primerValor($datos, ['longitud', 'longitude', 'gps_longitud', 'lng', 'lon']);

    if ((!is_numeric($latitud) || !is_numeric($longitud))) {
        foreach (['coordenadas_gps', 'coordenadas', 'ubicacion_gps'] as $clave) {
            if (!isset($datos[$clave]) || !is_scalar($datos[$clave])) {
                continue;
            }
            preg_match_all('/-?\d+(?:\.\d+)?/', (string)$datos[$clave], $numeros);
            if (count($numeros[0]) >= 2) {
                $latitud = $numeros[0][0];
                $longitud = $numeros[0][1];
                break;
            }
        }
    }

    if (!is_numeric($latitud) || !is_numeric($longitud)) {
        return [null, null];
    }

    $latitud = (float)$latitud;
    $longitud = (float)$longitud;
    if ($latitud < -90 || $latitud > 90 || $longitud < -180 || $longitud > 180) {
        return [null, null];
    }

    return [$latitud, $longitud];
}

function normalizarEvidenciasFotograficas(array &$datos): void
{
    if (!array_key_exists('evidencias_fotograficas_json', $datos)) {
        return;
    }

    $json = $datos['evidencias_fotograficas_json'];
    $evidencias = is_string($json) ? json_decode($json, true) : null;
    if (!is_array($evidencias) || count($evidencias) > 10) {
        responder(false, 'Adjunta como máximo 10 evidencias fotográficas válidas.', [], 422);
    }

    $normalizadas = [];
    foreach ($evidencias as $evidencia) {
        if (!is_array($evidencia)) {
            responder(false, 'Una de las evidencias fotográficas no tiene un formato válido.', [], 422);
        }

        $src = $evidencia['src'] ?? '';
        $nombre = $evidencia['nombre'] ?? 'Evidencia fotográfica';
        if (
            !is_string($src) ||
            strlen($src) > 450000 ||
            !preg_match('#^data:image/(?:jpeg|png|webp);base64,[A-Za-z0-9+/=]+$#', $src)
        ) {
            responder(false, 'Una de las evidencias fotográficas no es válida o supera el tamaño permitido.', [], 422);
        }

        $normalizadas[] = [
            'nombre' => substr(trim(is_scalar($nombre) ? (string)$nombre : ''), 0, 640),
            'src' => $src
        ];
    }

    $datos['evidencias_fotograficas'] = $normalizadas;
    $datos['foto_evidencia_b64'] = '';
    unset($datos['evidencias_fotograficas_json']);
}

function extraerNombreEstablecimiento(array $datos, string $formato): string
{
    $claves = [
        'nombre_establecimiento_043',
        'establecimiento_043',
        'nombre_establecimiento',
        'establecimiento',
        'razon_social',
        'nombre_comercial',
        'nombre_empresa',
        'nombre_entidad',
        'nombre_ips',
        'nombre_vehiculo',
        'medio_publicitario',
        'nombre_producto',
        'propietario_nombre',
        'propietario'
    ];

    foreach ($claves as $clave) {
        $valor = $datos[$clave] ?? null;
        if (!is_scalar($valor)) {
            continue;
        }
        $valor = trim((string)$valor);
        if ($valor !== '' && strtolower($valor) !== 'sin especificar') {
            return substr($valor, 0, 200);
        }
    }

    $placa = trim((string)($datos['medio_vehiculo_placa'] ?? $datos['vehiculo_placa'] ?? ''));
    if ($placa !== '') {
        return 'Vehículo ' . substr($placa, 0, 160);
    }

    return 'Formato ' . strtoupper($formato);
}

/* =========================================================
   3. NORMALIZACIÓN DEL FORMATO
   ========================================================= */

function normalizarFormato(string $formato): string
{
    $formato = strtolower(trim($formato));
    $formato = str_replace('_', '-', $formato);

    if (preg_match('/(\d{3})$/', $formato, $coincidencia)) {
        return 'ft-gsa-' . $coincidencia[1];
    }

    return $formato;
}

/* =========================================================
   4. DECODIFICAR LOS DATOS DEL FORMULARIO
   ========================================================= */

function obtenerDatosFormulario(array $entrada): array
{
    $datos = $entrada['datos_json'] ?? $entrada['datos'] ?? null;

    if (is_string($datos)) {
        $decodificados = json_decode($datos, true);

        if (is_array($decodificados)) {
            return $decodificados;
        }
    }

    if (is_array($datos)) {
        return $datos;
    }

    return $entrada;
}

/* =========================================================
   5. CONSULTAR SIGUIENTE CONSECUTIVO (VISTA PREVIA)
   ========================================================= */

function consultarSiguienteNumero(PDO $conexion): string
{
    $ultimo = (int)$conexion->query(
        'SELECT COALESCE(ultimo_numero, 0)
         FROM obs_acta_consecutivo
         WHERE id = 1
         LIMIT 1'
    )->fetchColumn();
    $totalActas = (int)$conexion->query(
        'SELECT COUNT(*) FROM actas_inspeccion'
    )->fetchColumn();
    $ultimoActa = (int)$conexion->query(
        "SELECT COALESCE(MAX(CAST(acta_numero AS UNSIGNED)), 0)
         FROM actas_inspeccion
         WHERE acta_numero REGEXP '^[0-9]+$'"
    )->fetchColumn();

    $ultimo = $totalActas === 0
        ? 0
        : max($ultimo, $ultimoActa > 0 ? $ultimoActa : $totalActas);

    return str_pad(
        (string)($ultimo + 1),
        3,
        '0',
        STR_PAD_LEFT
    );
}

/* =========================================================
   6. GENERAR CONSECUTIVO DEFINITIVO
   IMPORTANTE: ejecutar dentro de una transacción.
   ========================================================= */

function generarNumeroActa(PDO $conexion): string
{
    $conexion->exec(
        'INSERT IGNORE INTO obs_acta_consecutivo
         (id, ultimo_numero)
         VALUES (1, 0)'
    );

    $consulta = $conexion->query(
        'SELECT ultimo_numero
         FROM obs_acta_consecutivo
         WHERE id = 1
         FOR UPDATE'
    );

    $fila = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$fila) {
        throw new RuntimeException(
            'No fue posible bloquear el consecutivo de actas.'
        );
    }

    $totalActas = (int)$conexion->query(
        'SELECT COUNT(*) FROM actas_inspeccion'
    )->fetchColumn();
    $ultimoActa = (int)$conexion->query(
        "SELECT COALESCE(MAX(CAST(acta_numero AS UNSIGNED)), 0)
         FROM actas_inspeccion
         WHERE acta_numero REGEXP '^[0-9]+$'"
    )->fetchColumn();
    $ultimoNumero = $totalActas === 0
        ? 0
        : max(
            (int)$fila['ultimo_numero'],
            $ultimoActa > 0 ? $ultimoActa : $totalActas
        );
    $nuevoNumero = $ultimoNumero + 1;

    $actualizar = $conexion->prepare(
        'UPDATE obs_acta_consecutivo
         SET ultimo_numero = :numero
         WHERE id = 1'
    );

    $actualizar->execute([
        'numero' => $nuevoNumero
    ]);

    return str_pad(
        (string)$nuevoNumero,
        3,
        '0',
        STR_PAD_LEFT
    );
}

/* =========================================================
   7. SINCRONIZAR EL NÚMERO CON LOS CAMPOS DEL FORMULARIO
   ========================================================= */

function sincronizarNumeroEnFormulario(
    array &$datos,
    string $formato,
    string $numero
): void {
    // Campo unificado.
    $datos['acta_numero'] = $numero;

    $camposPorFormato = [
        'ft-gsa-020' => ['acta_numero'],
        'ft-gsa-021' => ['acta_numero'],
        'ft-gsa-022' => ['numero_acta_medida'],
        'ft-gsa-024' => ['acta_numero'],
        'ft-gsa-025' => ['acta_asociada_025'],
        'ft-gsa-026' => ['acta_numero'],
        'ft-gsa-027' => ['acta_aplicacion_ref_027'],
        'ft-gsa-030' => ['acta_numero_030'],
        'ft-gsa-035' => ['acta_numero'],
        'ft-gsa-036' => ['numero_acta'],
        'ft-gsa-038' => ['acta_numero'],
        'ft-gsa-039' => ['acta_numero'],
        'ft-gsa-040' => ['acta_numero'],
        'ft-gsa-041' => ['acta_numero'],
        'ft-gsa-042' => ['acta_numero'],
        'ft-gsa-043' => ['num_acta'],
        'ft-gsa-044' => ['acta_numero'],
        'ft-gsa-045' => ['acta_numero_045'],
        'ft-gsa-092' => ['acta_numero']
    ];

    foreach ($camposPorFormato[$formato] ?? [] as $campo) {
        $datos[$campo] = $numero;
    }

    if ($formato === 'ft-gsa-043') {
        $datos['acta_numero'] = $numero;
    }

    foreach (['numero_acta', 'acta_numero'] as $campo) {
        if (array_key_exists($campo, $datos)) {
            $datos[$campo] = $numero;
        }
    }
}

/* =========================================================
   8. VALIDAR FECHA
   ========================================================= */

function normalizarFecha($fecha): ?string
{
    if (!$fecha) {
        return null;
    }

    $fecha = trim((string)$fecha);

    $objetoFecha = DateTime::createFromFormat('Y-m-d', $fecha);

    if (
        !$objetoFecha ||
        $objetoFecha->format('Y-m-d') !== $fecha
    ) {
        return null;
    }

    return $fecha;
}

/* =========================================================
   9. PROCESAR SOLICITUD
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(
        false,
        'Método de solicitud no permitido.',
        [],
        405
    );
}

if (empty($_SESSION['usuario_id'])) {
    responder(
        false,
        'Inicia sesión para guardar formatos.',
        [],
        401
    );
}

$entrada = obtenerDatosEntrada();

try {
    $conexion = db();

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $accion = strtolower(
        trim((string)primerValor(
            $entrada,
            ['accion', 'action'],
            'guardar'
        ))
    );

    /* -----------------------------------------------------
       9.1. CONSULTAR SIGUIENTE ACTA
       ----------------------------------------------------- */

    if (
        $accion === 'siguiente_acta' ||
        $accion === 'siguiente'
    ) {
        $numero = consultarSiguienteNumero($conexion);

        responder(
            true,
            'Consecutivo consultado correctamente.',
            [
                'acta_numero' => $numero,
                'numero' => $numero
            ]
        );
    }

    /* -----------------------------------------------------
       9.2. ANULAR ACTA
       ----------------------------------------------------- */

    if (
        $accion === 'eliminar' ||
        $accion === 'anular'
    ) {
        $id = (int)primerValor(
            $entrada,
            ['id', 'acta_id'],
            0
        );

        if ($id <= 0) {
            responder(
                false,
                'No se recibió un identificador de acta válido.',
                [],
                400
            );
        }

        $consulta = $conexion->prepare(
            'SELECT id, estado
             FROM actas_inspeccion
             WHERE id = :id
             LIMIT 1'
        );

        $consulta->execute(['id' => $id]);

        $acta = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$acta) {
            responder(
                false,
                'El acta que intentas anular no existe.',
                [],
                404
            );
        }

        if ($acta['estado'] === 'anulada') {
            responder(
                true,
                'El acta ya se encuentra anulada.',
                ['id' => $id]
            );
        }

        $anular = $conexion->prepare(
            "UPDATE actas_inspeccion
             SET estado = 'anulada'
             WHERE id = :id"
        );

        $anular->execute(['id' => $id]);

        responder(
            true,
            'Acta anulada correctamente. Su consecutivo queda reservado.',
            ['id' => $id]
        );
    }

    /* -----------------------------------------------------
       9.3. PREPARAR DATOS DEL FORMULARIO
       ----------------------------------------------------- */

    $datos = obtenerDatosFormulario($entrada);
    normalizarEvidenciasFotograficas($datos);
    [$latitud, $longitud] = extraerCoordenadas($datos);

    $formatoOriginal = (string)primerValor(
        $entrada,
        ['formato', 'tipo_formato'],
        primerValor($datos, ['formato', 'tipo_formato'], '')
    );

    $formato = normalizarFormato($formatoOriginal);

    if (
        !preg_match('/^ft-gsa-\d{3}$/', $formato)
    ) {
        responder(
            false,
            'El formato recibido no es válido.',
            ['formato_recibido' => $formatoOriginal],
            400
        );
    }

    $id = (int)primerValor(
        $entrada,
        ['id', 'acta_id'],
        primerValor($datos, ['id'], 0)
    );

    $claveCliente = primerValor(
        $entrada,
        ['clave_cliente'],
        primerValor($datos, ['clave_cliente'], null)
    );
    if (
        $id <= 0 &&
        is_string($claveCliente) &&
        preg_match('/^[a-zA-Z0-9_-]{20,100}$/', $claveCliente)
    ) {
        $datos['clave_cliente'] = $claveCliente;
        $buscarSolicitud = $conexion->prepare(
            "SELECT id
             FROM actas_inspeccion
             WHERE JSON_VALID(datos_json)
               AND JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.clave_cliente')) = :clave_cliente
             LIMIT 1"
        );
        $buscarSolicitud->execute(['clave_cliente' => $claveCliente]);
        $idExistente = (int)$buscarSolicitud->fetchColumn();
        if ($idExistente > 0) {
            $id = $idExistente;
        }
    }

    $contextoAnexo = $_SESSION['formato_anexo_contexto'] ?? [];
    if (
        !is_array($contextoAnexo) ||
        empty($contextoAnexo['creado_en']) ||
        (int)$contextoAnexo['creado_en'] < time() - 1800
    ) {
        unset($_SESSION['formato_anexo_contexto']);
        $contextoAnexo = [];
    }
    $anexoDeEstablecimiento = ($contextoAnexo['tipo'] ?? '') === 'establecimiento'
        && (int)($contextoAnexo['establecimiento_id'] ?? 0) > 0;

    $establecimiento = trim((string)primerValor(
        $entrada,
        [
            'nombre_establecimiento',
            'establecimiento',
            'razon_social',
            'nombre_comercial'
        ],
        ''
    ));
    if ($establecimiento === '') {
        $establecimiento = extraerNombreEstablecimiento($datos, $formato);
    }

    $inspector = trim((string)primerValor(
        $entrada,
        ['nombre_inspector', 'inspector'],
        primerValor(
            $datos,
            ['nombre_inspector', 'inspector'],
            $_SESSION['usuario_nombre'] ?? 'Sin especificar'
        )
    ));

    if ($establecimiento === '') {
        $establecimiento = 'Sin especificar';
    }
    if ($establecimiento === 'Sin especificar' && !empty($contextoAnexo['establecimiento'])) {
        $establecimiento = (string)$contextoAnexo['establecimiento'];
    }

    if ($inspector === '') {
        $inspector = 'Sin especificar';
    }

    $fecha = normalizarFecha(
        primerValor(
            $entrada,
            ['fecha_inspeccion', 'fecha_visita', 'fecha'],
            primerValor(
                $datos,
                ['fecha_inspeccion', 'fecha_visita', 'fecha'],
                null
            )
        )
    );

    $calificacionEntrada = primerValor(
        $entrada,
        ['calificacion_total', 'puntaje_total'],
        primerValor(
            $datos,
            ['calificacion_total', 'puntaje_total'],
            null
        )
    );

    $calificacion = is_numeric($calificacionEntrada)
        ? (float)$calificacionEntrada
        : 0.0;

    $concepto = primerValor(
        $entrada,
        ['concepto_sanitario'],
        primerValor($datos, ['concepto_sanitario'], null)
    );

    $firmaEntrada = primerValor(
        $entrada,
        ['firma_inspector', 'firma_inspector_b64'],
        primerValor($datos, ['firma_inspector', 'firma_inspector_b64'], null)
    );
    $firmaInspector = is_scalar($firmaEntrada) ? (string)$firmaEntrada : null;

    $establecimientoId = primerValor(
        $entrada,
        ['establecimiento_id'],
        primerValor(
            $datos,
            ['establecimiento_id'],
            $contextoAnexo['establecimiento_id'] ?? null
        )
    );

    $establecimientoId = (
        $establecimientoId !== null &&
        (int)$establecimientoId > 0
    ) ? (int)$establecimientoId : null;

    $anexoDeId = (int)primerValor(
        $entrada,
        ['anexo_de'],
        primerValor(
            $datos,
            ['anexo_de_acta_id'],
            $contextoAnexo['acta_id'] ?? 0
        )
    );
    $grupoAnexoClave = (string)primerValor($datos, ['grupo_anexo_clave'], '');
    if ($anexoDeId > 0) {
        $consultaAnexo = $conexion->prepare(
            'SELECT id, establecimiento_id, establecimiento, datos_json
             FROM actas_inspeccion WHERE id = :id'
        );
        $consultaAnexo->execute(['id' => $anexoDeId]);
        $actaBase = $consultaAnexo->fetch(PDO::FETCH_ASSOC);
        if (!$actaBase) {
            responder(false, 'No se encontró el formato base para anexar.', [], 404);
        }

        if ($establecimientoId === null && (int)($actaBase['establecimiento_id'] ?? 0) > 0) {
            $establecimientoId = (int)$actaBase['establecimiento_id'];
        }
        $establecimiento = trim((string)($actaBase['establecimiento'] ?: $establecimiento));
        $datosBase = json_decode((string)($actaBase['datos_json'] ?? ''), true);
        $datosBase = is_array($datosBase) ? $datosBase : [];
        $grupoAnexo = (string)($datosBase['grupo_anexo_clave'] ?? '');
        if ($grupoAnexo === '' && $establecimientoId !== null) {
            $grupoAnexo = 'establecimiento:' . $establecimientoId;
        }
        if ($grupoAnexo === '') {
            $documento = $datosBase['cc_nit_propietario']
                ?? $datosBase['cedula_propietario']
                ?? $datosBase['documento_propietario']
                ?? $datosBase['cedula_nit']
                ?? $datosBase['nit']
                ?? '';
            $documento = preg_replace('/[^a-zA-Z0-9]/', '', strtolower((string)$documento));
            if ($documento !== '') {
                $grupoAnexo = 'doc:' . $documento;
            } else {
                $nombreGrupo = preg_replace('/\s+/', ' ', strtolower(trim($establecimiento)));
                if (function_exists('iconv')) {
                    $transliterado = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nombreGrupo);
                    if ($transliterado !== false) {
                        $nombreGrupo = $transliterado;
                    }
                }
                $grupoAnexo = $nombreGrupo !== ''
                    ? 'nombre:' . $nombreGrupo
                    : 'acta:' . $anexoDeId;
            }
        }
        $grupoAnexoClave = $grupoAnexo;
        $datos['establecimiento_id'] = $establecimientoId;
        $datos['grupo_anexo_clave'] = $grupoAnexo;
        $datos['anexo_de_acta_id'] = $anexoDeId;
    }

    if ($establecimientoId !== null) {
        $consultaEstablecimiento = $conexion->prepare(
            'SELECT id FROM establecimientos WHERE id = :id'
        );
        $consultaEstablecimiento->execute(['id' => $establecimientoId]);
        if (!$consultaEstablecimiento->fetchColumn()) {
            responder(false, 'El establecimiento relacionado no existe.', [], 400);
        }
        $datos['establecimiento_id'] = $establecimientoId;
        if (empty($datos['grupo_anexo_clave'])) {
            $datos['grupo_anexo_clave'] = 'establecimiento:' . $establecimientoId;
        }
        $grupoAnexoClave = (string)$datos['grupo_anexo_clave'];
        if ($anexoDeEstablecimiento && $id <= 0 && $anexoDeId <= 0) {
            $grupoAnexoClave = 'anexo-establecimiento:' . $establecimientoId;
            $datos['grupo_anexo_clave'] = $grupoAnexoClave;
        }
    }

    $usuarioId = isset($_SESSION['usuario_id'])
        ? (int)$_SESSION['usuario_id']
        : null;

    /* -----------------------------------------------------
       9.4. INICIAR TRANSACCIÓN
       ----------------------------------------------------- */

    $conexion->beginTransaction();

    if ($id > 0) {
        /* -----------------------------------------------
           EDICIÓN: conservar el consecutivo original
           ----------------------------------------------- */

        $consulta = $conexion->prepare(
            'SELECT id, acta_numero, estado, datos_json,
                    anexo_de_acta_id, grupo_anexo_clave
             FROM actas_inspeccion
             WHERE id = :id
             FOR UPDATE'
        );

        $consulta->execute(['id' => $id]);

        $existente = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$existente) {
            $conexion->rollBack();

            responder(
                false,
                'No se encontró el acta que deseas editar.',
                [],
                404
            );
        }

        $datosExistentes = json_decode((string)($existente['datos_json'] ?? ''), true);
        $datosExistentes = is_array($datosExistentes) ? $datosExistentes : [];
        $anexoExistenteId = (int)($existente['anexo_de_acta_id'] ?? 0);
        if ($anexoExistenteId <= 0) {
            $anexoExistenteId = (int)($datosExistentes['anexo_de_acta_id'] ?? 0);
        }
        $anexoDeId = $anexoExistenteId;
        $grupoAnexoClave = (string)(
            $existente['grupo_anexo_clave']
            ?? $datosExistentes['grupo_anexo_clave']
            ?? $grupoAnexoClave
        );
        if ($anexoDeId > 0) {
            $datos['anexo_de_acta_id'] = $anexoDeId;
            $datos['grupo_anexo_clave'] = $grupoAnexoClave;
        } else {
            unset($datos['anexo_de_acta_id']);
        }
        if ($grupoAnexoClave !== '') {
            $datos['grupo_anexo_clave'] = $grupoAnexoClave;
        }

        if ($existente['estado'] === 'anulada') {
            $conexion->rollBack();

            responder(
                false,
                'No se puede editar un acta que ya está anulada.',
                [],
                409
            );
        }

        $numero = trim((string)$existente['acta_numero']);

        // Compatibilidad con registros antiguos sin número.
        if ($numero === '') {
            $numero = generarNumeroActa($conexion);
        }

        sincronizarNumeroEnFormulario(
            $datos,
            $formato,
            $numero
        );

        $json = json_encode(
            $datos,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_INVALID_UTF8_SUBSTITUTE
        );

        if ($json === false) {
            throw new RuntimeException(
                'No fue posible convertir los datos del formulario.'
            );
        }

        $actualizar = $conexion->prepare(
            "UPDATE actas_inspeccion
             SET
                acta_numero = :acta_numero,
                establecimiento_id = :establecimiento_id,
                establecimiento = :establecimiento,
                inspector = :inspector,
                tipo_formato = :tipo_formato,
                calificacion_total = :calificacion_total,
                concepto_sanitario = :concepto_sanitario,
                fecha_inspeccion = :fecha_inspeccion,
                estado = 'completada',
                fecha_registro = COALESCE(fecha_registro, NOW()),
                firma_inspector = COALESCE(NULLIF(:firma_inspector, ''), firma_inspector),
                latitud = :latitud,
                longitud = :longitud,
                anexo_de_acta_id = :anexo_de_acta_id,
                grupo_anexo_clave = :grupo_anexo_clave,
                datos_json = :datos_json
             WHERE id = :id"
        );

        $actualizar->execute([
            'acta_numero' => $numero,
            'establecimiento_id' => $establecimientoId,
            'establecimiento' => $establecimiento,
            'inspector' => $inspector,
            'tipo_formato' => $formato,
            'calificacion_total' => $calificacion,
            'concepto_sanitario' => $concepto,
            'fecha_inspeccion' => $fecha,
            'firma_inspector' => $firmaInspector,
            'latitud' => $latitud,
            'longitud' => $longitud,
            'anexo_de_acta_id' => $anexoDeId > 0 ? $anexoDeId : null,
            'grupo_anexo_clave' => $grupoAnexoClave !== '' ? $grupoAnexoClave : null,
            'datos_json' => $json,
            'id' => $id
        ]);

        $conexion->commit();
        unset($_SESSION['formato_anexo_contexto']);

        responder(
            true,
            'Acta actualizada correctamente.',
            [
                'id' => $id,
                'acta_numero' => $numero,
                'formato' => $formato,
                'estado' => 'completada'
            ]
        );
    }

    /* -----------------------------------------------------
       9.5. NUEVA ACTA: generar consecutivo global
       ----------------------------------------------------- */

    $numero = generarNumeroActa($conexion);

    sincronizarNumeroEnFormulario(
        $datos,
        $formato,
        $numero
    );

    $json = json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    if ($json === false) {
        throw new RuntimeException(
            'No fue posible convertir los datos del formulario.'
        );
    }

    $insertar = $conexion->prepare(
        "INSERT INTO actas_inspeccion (
            acta_numero,
            establecimiento_id,
            establecimiento,
            inspector,
            tipo_formato,
            calificacion_total,
            concepto_sanitario,
            fecha_inspeccion,
            fecha_registro,
            firma_inspector,
            latitud,
            longitud,
            anexo_de_acta_id,
            grupo_anexo_clave,
            estado,
            datos_json,
            usuario_id
        ) VALUES (
            :acta_numero,
            :establecimiento_id,
            :establecimiento,
            :inspector,
            :tipo_formato,
            :calificacion_total,
            :concepto_sanitario,
            :fecha_inspeccion,
            NOW(),
            :firma_inspector,
            :latitud,
            :longitud,
            :anexo_de_acta_id,
            :grupo_anexo_clave,
            'completada',
            :datos_json,
            :usuario_id
        )"
    );

    $insertar->execute([
        'acta_numero' => $numero,
        'establecimiento_id' => $establecimientoId,
        'establecimiento' => $establecimiento,
        'inspector' => $inspector,
        'tipo_formato' => $formato,
        'calificacion_total' => $calificacion,
        'concepto_sanitario' => $concepto,
        'fecha_inspeccion' => $fecha,
        'firma_inspector' => $firmaInspector ?? '',
        'latitud' => $latitud,
        'longitud' => $longitud,
        'anexo_de_acta_id' => $anexoDeId > 0 ? $anexoDeId : null,
        'grupo_anexo_clave' => $grupoAnexoClave !== '' ? $grupoAnexoClave : null,
        'datos_json' => $json,
        'usuario_id' => $usuarioId
    ]);

    $nuevoId = (int)$conexion->lastInsertId();

    $conexion->commit();
    unset($_SESSION['formato_anexo_contexto']);

    responder(
        true,
        'Acta guardada correctamente.',
        [
            'id' => $nuevoId,
            'acta_numero' => $numero,
            'formato' => $formato,
            'estado' => 'completada'
        ]
    );

} catch (Throwable $ex) {
    if (
        isset($conexion) &&
        $conexion instanceof PDO &&
        $conexion->inTransaction()
    ) {
        $conexion->rollBack();
    }

    error_log(
        'OBS SANIDAD guardar_inspeccion_unificado: ' .
        $ex->getMessage()
    );

    responder(
        false,
        'No fue posible guardar la información del acta. Revisa los datos e intenta nuevamente.',
        [],
        500
    );
}
