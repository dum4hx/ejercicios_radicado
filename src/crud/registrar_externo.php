<?php
session_start();
require_once '../db.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$id_rad = $input['id_rad'] ?? null;
$fecha = $input['fecha'] ?? null;
$cedula_dest = $input['cedula_dest'] ?? null;
$cedula_remit = $input['cedula_remit'] ?? ($_SESSION['cedula'] ?? null);
$nombre_remit = $input['nombre_remit'] ?? null;
$id_ciudad = $input['id_ciudad'] ?? 1;

if (!$id_rad || !$fecha || !$cedula_dest || !$cedula_remit || !$nombre_remit) {
    echo json_encode(['ok' => false, 'message' => 'Faltan datos obligatorios']);
    exit;
}

// Normalizar fecha si viene con 'T' de datetime-local
$fecha_sql = str_replace('T', ' ', $fecha);
try {
    $stmt = $pdo->prepare("INSERT INTO radicado_externo (id_rad, cedula_remit, id_ciudad, fecha, cedula_dest, nombre_remit) VALUES (:id_rad, :cedula_remit, :id_ciudad, :fecha, :cedula_dest, :nombre_remit)");
    $stmt->execute([
        ':id_rad' => $id_rad,
        ':cedula_remit' => $cedula_remit,
        ':id_ciudad' => $id_ciudad,
        ':fecha' => $fecha_sql,
        ':cedula_dest' => $cedula_dest,
        ':nombre_remit' => $nombre_remit
    ]);

    echo json_encode(['ok' => true, 'message' => 'Registro externo guardado']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Error al insertar: ' . $e->getMessage()]);
}
