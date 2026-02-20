<?php
require_once __DIR__.'/../../src/Services/CarritoService.php';
require_once __DIR__.'/../../src/Repositories/VarianteRepository.php';

header('Content-Type: application/json');

try {
    $varianteId = (int)($_POST['variante_id'] ?? 0);
    $cantidad = (int)($_POST['cantidad'] ?? 1);
    
    if ($varianteId <= 0 || $cantidad <= 0) {
        throw new Exception('Datos inválidos');
    }
    
    // Verificar stock disponible
    $varianteRepo = new VarianteRepository();
    $variante = $varianteRepo->findById($varianteId);
    
    if (!$variante) {
        throw new Exception('Variante no encontrada');
    }
    
    if ($variante['stock'] < $cantidad) {
        throw new Exception('Stock insuficiente');
    }
    
    $service = new CarritoService();
    $service->add($varianteId, $cantidad);
    
    echo json_encode(['ok' => true]);
    
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}