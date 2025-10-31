<?php
session_start();
require_once '../db.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$radicadoId = $input['radicado_id'] ?? $_POST['radicado_id'] ?? null;
$cedulaUsu = $_SESSION['cedula'] ?? ($input['cedula_usu'] ?? null);

if (!$radicadoId) {
    echo json_encode(['ok' => false, 'message' => 'radicado_id faltante']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO radicado_reserva (id_rad, cedula_usu, reserved_at, expires_at) VALUES (:id_rad, :cedula_usu, NOW(), DATE_ADD(NOW(), INTERVAL 5 MINUTE))");
    $stmt->bindParam(':id_rad', $radicadoId);
    $stmt->bindParam(':cedula_usu', $cedulaUsu);
    $stmt->execute();

    echo json_encode(['ok' => true, 'message' => 'Radicado reservado correctamente']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Error al reservar: ' . $e->getMessage()]);
}
