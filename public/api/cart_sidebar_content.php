<?php
require_once __DIR__.'/../../src/Services/CarritoService.php';
require_once __DIR__.'/../../src/Repositories/ProductoRepository.php';
require_once __DIR__.'/../../src/Repositories/VarianteRepository.php';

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
            if ($variante['talla'] && $variante['talla'] != 'Único') $descripcion .= $variante['talla'] . ' ';
            if ($variante['color'] && $variante['color'] != 'Estándar') $descripcion .= $variante['color'];
            if (empty($descripcion)) $descripcion = 'Estándar';
            
            $items[] = [
                'variante_id' => $varianteId,
                'nombre' => $producto['nombre'],
                'variante_desc' => $descripcion,
                'imagen' => $producto['imagen'],
                'precio' => $variante['precio'],
                'cantidad' => $cantidad,
                'subtotal' => $subtotal
            ];
        }
    }
}
?>

<div class="cart-sidebar-items">
    <?php if (empty($items)): ?>
        <div class="empty-cart-message">
            <div class="empty-cart-icon">🛒</div>
            <h3>Tu carrito está vacío</h3>
            <p>¿Listo para comenzar? Explora nuestros productos</p>
            <a href="catalogo.php" class="btn-explore" onclick="closeSidebar()">Ver productos</a>
        </div>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
        <div class="cart-item">
            <img src="../assets/img/productos/<?= htmlspecialchars($item['imagen']) ?>" 
                 alt="<?= htmlspecialchars($item['nombre']) ?>" 
                 class="cart-item-image">
            <div class="cart-item-details">
                <div class="cart-item-title"><?= htmlspecialchars($item['nombre']) ?></div>
                <div class="cart-item-variant"><?= htmlspecialchars($item['variante_desc']) ?></div>
                <div class="cart-item-price-line">
                    <span class="cart-item-price"><?= number_format($item['precio'], 2) ?> €</span>
                    <span class="cart-item-quantity">x <?= $item['cantidad'] ?></span>
                </div>
                <div class="cart-item-subtotal"><?= number_format($item['subtotal'], 2) ?> €</div>
            </div>
            <button onclick="removeFromCart(<?= $item['variante_id'] ?>)" 
                    class="cart-item-remove" 
                    title="Eliminar">🗑️</button>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="cart-sidebar-footer">
    <div class="cart-total">
        <span>Total:</span>
        <span class="total-amount"><?= number_format($total, 2) ?> €</span>
    </div>
    
    <?php if (!empty($items)): ?>
    <div class="cart-actions">
        <a href="carrito.php" class="btn-view-cart">
            Ver carrito detallado
        </a>
        <button onclick="buyNowFromCart()" class="btn-buy-now-cart">
            Comprar ahora
        </button>
    </div>
    
    <div class="secure-badge">
        <span>🔒</span> Pago seguro
    </div>
    <?php endif; ?>
</div>

<script>
function buyNowFromCart() {
    // Cerrar sidebar
    document.getElementById('cart-sidebar').classList.remove('open');
    document.getElementById('cart-overlay').classList.remove('open');
    // Ir a checkout
    window.location.href = 'checkout.php';
}
</script>