<?php
require_once __DIR__.'/../../src/Services/CarritoService.php';

header('Content-Type: application/json');

$service = new CarritoService();
$carrito = $service->all();
$count = array_sum($carrito);

echo json_encode(['count' => $count]);