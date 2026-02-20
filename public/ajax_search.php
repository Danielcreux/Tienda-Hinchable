<?php
require_once __DIR__.'/../src/Repositories/ProductoRepository.php';
header('Content-Type: application/json');
$q = $_GET['q'] ?? '';
$repo = new ProductoRepository();
echo json_encode($repo->buscar($q));