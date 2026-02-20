<?php
require_once __DIR__.'/../../src/Services/CarritoService.php';

header('Content-Type: application/json');

$varianteId = (int)($_POST['variante_id'] ?? 0);

if ($varianteId > 0) {
    $service = new CarritoService();
    $service->remove($varianteId);
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'error' => 'ID inválido']);
}