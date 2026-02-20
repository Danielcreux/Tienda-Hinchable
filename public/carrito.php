<?php
require_once __DIR__.'/../src/Services/CarritoService.php';
require_once __DIR__.'/../src/Repositories/ProductoRepository.php';
require_once __DIR__.'/../src/Repositories/VarianteRepository.php';
require_once __DIR__.'/../src/Services/PedidoService.php';

session_start();
$carritoService = new CarritoService();
$productoRepo = new ProductoRepository();
$varianteRepo = new VarianteRepository();

$carrito = $carritoService->all();
$items = [];
$total = 0;

foreach ($carrito as $varianteId => $cantidad) {
    $variante = $varianteRepo->findById($varianteId);
    if ($variante) {
        $producto = $productoRepo->findById($variante['producto_id']);
        if ($producto) {
            $subtotal = $variante['precio'] * $cantidad;
            $total += $subtotal;
            
            $descripcion = '';
            if ($variante['talla'] && $variante['talla'] != 'Único') $descripcion .= 'Talla: ' . $variante['talla'] . ' ';
            if ($variante['color'] && $variante['color'] != 'Estándar') $descripcion .= 'Color: ' . $variante['color'];
            if (empty($descripcion)) $descripcion = 'Estándar';
            
            $items[] = [
                'variante_id' => $varianteId,
                'producto_id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'descripcion' => $descripcion,
                'imagen' => $producto['imagen'],
                'precio' => $variante['precio'],
                'cantidad' => $cantidad,
                'subtotal' => $subtotal
            ];
        }
    }
}

// Procesar actualizaciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['actualizar'])) {
        foreach ($_POST['cantidades'] as $varianteId => $cantidad) {
            $carritoService->update((int)$varianteId, (int)$cantidad);
        }
        header("Location: carrito.php");
        exit;
    }
    
    if (isset($_POST['eliminar'])) {
        $carritoService->remove((int)$_POST['variante_id']);
        header("Location: carrito.php");
        exit;
    }
    
    if (isset($_POST['vaciar'])) {
        $carritoService->clear();
        header("Location: carrito.php");
        exit;
    }
    
    if (isset($_POST['checkout'])) {
        header("Location: checkout.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/carrito.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="header-content">
        <h1>Tienda de Hinchables</h1>
        <div class="header-actions">
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="carrito.php" class="active">🛒 Carrito (<?= $carritoService->contar() ?>)</a>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span>👤 <?= $_SESSION['usuario_nombre'] ?? 'Usuario' ?></span>
                <a href="logout.php">Salir</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="carrito-main">
    <h1 class="page-title">Tu Carrito de Compras</h1>
    
    <?php if (empty($items)): ?>
    <div class="carrito-vacio">
        <div class="empty-icon">🛒</div>
        <h2>Tu carrito está vacío</h2>
        <p>Parece que aún no has añadido ningún producto a tu carrito.</p>
        <a href="catalogo.php" class="btn-explorar">Explorar productos</a>
    </div>
    <?php else: ?>
    
    <form method="POST" class="carrito-form">
        <div class="carrito-grid">
            <!-- Lista de productos -->
            <div class="carrito-items">
                <?php foreach ($items as $item): ?>
                <div class="carrito-item">
                    <img src="../assets/img/productos/<?= htmlspecialchars($item['imagen']) ?>" 
                         alt="<?= htmlspecialchars($item['nombre']) ?>" 
                         class="item-imagen">
                    
                    <div class="item-info">
                        <h3 class="item-nombre"><?= htmlspecialchars($item['nombre']) ?></h3>
                        <p class="item-variante"><?= htmlspecialchars($item['descripcion']) ?></p>
                        <p class="item-precio-unitario"><?= number_format($item['precio'], 2) ?> € c/u</p>
                    </div>
                    
                    <div class="item-cantidad">
                        <label>Cantidad:</label>
                        <input type="number" 
                               name="cantidades[<?= $item['variante_id'] ?>]" 
                               value="<?= $item['cantidad'] ?>" 
                               min="1" 
                               max="10"
                               class="input-cantidad">
                    </div>
                    
                    <div class="item-subtotal">
                        <span class="subtotal-label">Subtotal:</span>
                        <span class="subtotal-valor"><?= number_format($item['subtotal'], 2) ?> €</span>
                    </div>
                    
                    <div class="item-acciones">
                        <button type="submit" name="eliminar" value="1" class="btn-eliminar" 
                                onclick="this.form.elements['variante_id'].value=<?= $item['variante_id'] ?>">
                            🗑️
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <input type="hidden" name="variante_id" id="variante_id" value="">
            </div>
            
            <!-- Resumen del pedido -->
            <div class="carrito-resumen">
                <h2>Resumen del pedido</h2>
                
                <div class="resumen-detalles">
                    <div class="resumen-fila">
                        <span>Subtotal:</span>
                        <span><?= number_format($total, 2) ?> €</span>
                    </div>
                    
                    <?php $envio = $total >= 50 ? 0 : 4.99; ?>
                    <div class="resumen-fila">
                        <span>Envío:</span>
                        <span><?= $envio == 0 ? 'Gratis' : number_format($envio, 2) . ' €' ?></span>
                    </div>
                    
                    <?php if ($envio > 0): ?>
                    <div class="resumen-nota">
                        ¡Añade <?= number_format(50 - $total, 2) ?> € más para envío gratis!
                    </div>
                    <?php endif; ?>
                    
                    <div class="resumen-fila total">
                        <span>Total:</span>
                        <span class="total-valor"><?= number_format($total + $envio, 2) ?> €</span>
                    </div>
                </div>
                
                <div class="resumen-acciones">
                    <button type="submit" name="actualizar" class="btn-actualizar">
                        Actualizar carrito
                    </button>
                    
                    <button type="submit" name="checkout" class="btn-checkout">
                        Proceder al pago
                    </button>
                    
                    <button type="submit" name="vaciar" class="btn-vaciar">
                        Vaciar carrito
                    </button>
                </div>
                
                <div class="secure-payment">
                    <p>🔒 Pago 100% seguro</p>
                    <p>Aceptamos tarjetas, PayPal y Bizum</p>
                </div>
            </div>
        </div>
    </form>
    
    <?php endif; ?>
    
    <!-- Productos sugeridos -->
    <?php if (!empty($items)): 
        $repo = new ProductoRepository();
        $sugeridos = $repo->findAll();
        shuffle($sugeridos);
        $sugeridos = array_slice($sugeridos, 0, 4);
    ?>
    <section class="productos-sugeridos">
        <h2>También te puede interesar</h2>
        <div class="sugeridos-grid">
            <?php foreach ($sugeridos as $p): ?>
            <div class="sugerido-card">
                <img src="../assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" 
                     alt="<?= htmlspecialchars($p['nombre']) ?>">
                <h4><?= htmlspecialchars($p['nombre']) ?></h4>
                <p class="sugerido-precio"><?= number_format($p['precio'], 2) ?> €</p>
                <a href="producto.php?id=<?= $p['id'] ?>" class="btn-ver">Ver producto</a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3>Tienda de Hinchables</h3>
            <p>Tu mejor opción para el verano</p>
        </div>
        <div class="footer-section">
            <h4>Enlaces rápidos</h4>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="catalogo.php">Catálogo</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Contacto</h4>
            <p>📧 info@tiendahinchables.com</p>
            <p>📞 +34 123 456 789</p>
        </div>
    </div>
    <div class="footer-bottom">
        © <?= date('Y') ?> Tienda de Hinchables - Todos los derechos reservados
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar botones de eliminar
    document.querySelectorAll('.btn-eliminar').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const varianteId = this.closest('.carrito-item').querySelector('input[name^="cantidades"]').name.match(/\d+/)[0];
            document.getElementById('variante_id').value = varianteId;
        });
    });
});
</script>
</body>
</html>