<?php
require_once '../db.php';

header('Content-Type: application/json');

// Obtener datos del cuerpo JSON
$input = json_decode(file_get_contents('php://input'), true);

$id_rad = $input['id_rad'] ?? null;
$fecha = $input['fecha'] ?? null;
$cedula_dest = $input['cedula_dest'] ?? null;
$cedula_remit = $input['cedula_remit'] ?? null;
$nombre_remit = $input['nombre_remit'] ?? null;

if (!$id_rad || !$fecha || !$cedula_dest || !$cedula_remit || !$nombre_remit) {
    echo json_encode([
        'ok' => false,
        'message' => 'Datos incompletos'
    ]);
    exit;
}

try {
    // Insertar en la tabla radicado_externo
    $stmt = $pdo->prepare("INSERT INTO radicado_externo 
        (id_rad, fecha, cedula_dest, cedula_remit, nombre_remit) 
        VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $id_rad,
        $fecha,
        $cedula_dest,
        $cedula_remit,
        $nombre_remit
    ]);

    echo json_encode([
        'ok' => true
    ]);
} catch (Exception $e) {
    echo json_encode([
        'ok' => false,
        'message' => $e->getMessage()
    ]);
}
