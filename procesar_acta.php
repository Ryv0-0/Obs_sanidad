<?php
// procesar_acta.php (o al inicio de tu archivo de formulario)
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDBConnection();

    try {
        // Capturar los datos enviados por el formulario
        $acta_numero = $_POST['acta_numero'];
        $establecimiento = $_POST['nombre_establecimiento'];
        $inspector = $_POST['nombre_inspector'];
        $calificacion_total = $_POST['calificacion_total']; // Porcentaje o puntaje final
        $firma_inspector = $_POST['firma_inspector_b64']; // Base64 del canvas

        // Consulta de inserción
        $sql = "INSERT INTO actas_inspeccion (acta_numero, establecimiento, inspector, calificacion_total, firma_inspector, fecha_registro) 
                VALUES (:acta_numero, :establecimiento, :inspector, :calificacion_total, :firma_inspector, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':acta_numero' => $acta_numero,
            ':establecimiento' => $establecimiento,
            ':inspector' => $inspector,
            ':calificacion_total' => $calificacion_total,
            ':firma_inspector' => $firma_inspector
        ]);

        // Redireccionar al panel principal con un mensaje de éxito
        header("Location: OBSSanidad.php?modulo=registros&status=exito");
        exit();

    } catch (PDOException $e) {
        echo "Error al guardar el registro: " . $e->getMessage();
    }
}
?>