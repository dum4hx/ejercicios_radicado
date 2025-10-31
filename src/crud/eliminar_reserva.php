<?php
session_start();
require_once '../db.php';

// Difinir tipo de información a aceptar
header('Content-Type: application/json');

// Obtener información de la request
$input = json_decode(file_get_contents('php://input'), true);
$radicadoId = $input['radicado_id'] ?? $_POST['radicado_id'] ?? null;

// Validar información
if (!$radicadoId) {
    echo json_encode(['ok' => false, 'message' => 'radicado_id faltante']);
    exit;
}

// Hacer reserva de radicado
try {
    $stmt = $pdo->prepare("DELETE FROM radicado_reserva WHERE id_rad = :id_rad");
    $stmt->bindParam(':id_rad', $radicadoId);
    $stmt->execute();

    echo json_encode(['ok' => true, 'message' => 'Reserva eliminada correctamente']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Error al eliminar reserva: ' . $e->getMessage()]);
}
