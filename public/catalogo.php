<?php
require_once __DIR__ . '/../src/Repositories/ProductoRepository.php';
require_once __DIR__ . '/../src/Services/CarritoService.php';

$repo = new ProductoRepository();
$carritoService = new CarritoService();

$categoria = $_GET['categoria'] ?? null;
$productos = $categoria ? $repo->findByCategoria($categoria) : $repo->findAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo - Tienda de Hinchables</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
</head>
<body>

<header>
    <div class="header-content">
        <h1><img src="../assets/img/icons/logo.png" alt="Logo" style="height: 40px; vertical-align: middle;">Tienda de Hinchables</h1>
        <div class="header-actions">
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
            <span id="cart-toggle">🛒 Carrito (<span id="cart-count"><?= $carritoService->contar() ?></span>)</span>
        </div>
    </div>
</header>

<section class="productos">
    <?php foreach ($productos as $p): ?>
    <div class="card">
        <div class="card-image">
            <img src="../assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" 
                 alt="<?= htmlspecialchars($p['nombre']) ?>">
        </div>
        <div class="card-content">
            <h3><?= htmlspecialchars($p['nombre']) ?></h3>
            <div class="card-precio"><?= number_format($p['precio'], 2) ?> €</div>
            <a href="producto.php?id=<?= $p['id'] ?>" class="btn" style="text-align:center;">Ver opciones</a>
        </div>
    </div>
    <?php endforeach; ?>
</section>

<!-- Cart Sidebar -->
<div class="cart-sidebar-overlay" id="cart-overlay"></div>
<div class="cart-sidebar" id="cart-sidebar">
    <div class="cart-sidebar-header">
        <h2>Tu Carrito</h2>
        <button class="close-cart" id="close-cart">&times;</button>
    </div>
    <?php include 'api/cart_sidebar_content.php'; ?>
</div>

<script src="../assets/js/cart_sidebar.js"></script>
</body>
</html>