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
$subtotal = 0;

foreach ($carrito as $varianteId => $cantidad) {
    $variante = $varianteRepo->findById($varianteId);
    if ($variante) {
        $producto = $productoRepo->findById($variante['producto_id']);
        if ($producto) {
            $subtotalItem = $variante['precio'] * $cantidad;
            $subtotal += $subtotalItem;
            $items[] = [
                'variante' => $variante,
                'producto' => $producto,
                'cantidad' => $cantidad,
                'subtotal' => $subtotalItem
            ];
        }
    }
}

$envio = $subtotal >= 50 ? 0 : 4.99;
$total = $subtotal + $envio;

// Procesar pedido si se confirma
$pedidoConfirmado = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_pedido'])) {
    try {
        $pedidoService = new PedidoService();
        
        // Verificar si el usuario está logueado
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['redirect_after_login'] = 'checkout.php';
            header('Location: login.php');
            exit;
        }
        
        $pedidoService->confirmarPedido($_SESSION['usuario_id'], $carrito);
        $carritoService->clear();
        $pedidoConfirmado = true;
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar compra - Tienda de Hinchables</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/checkout.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="checkout-header">
    <div class="header-content">
        <h1>Tienda de Hinchables</h1>
        <div class="checkout-steps">
            <span class="step active">1. Carrito</span>
            <span class="step active">2. Datos de envío</span>
            <span class="step">3. Pago</span>
            <span class="step">4. Confirmación</span>
        </div>
    </div>
</header>

<?php if ($pedidoConfirmado): ?>
<!-- Página de confirmación -->
<main class="checkout-confirmation">
    <div class="confirmation-card">
        <div class="success-icon">✓</div>
        <h2>¡Pedido confirmado!</h2>
        <p>Hemos recibido tu pedido correctamente. Te enviaremos un email con los detalles.</p>
        <div class="confirmation-details">
            <p><strong>Número de pedido:</strong> #<?= rand(10000, 99999) ?></p>
            <p><strong>Total pagado:</strong> <?= number_format($total, 2) ?> €</p>
        </div>
        <a href="catalogo.php" class="btn-primary">Seguir comprando</a>
    </div>
</main>

<?php elseif (empty($items)): ?>
<!-- Carrito vacío -->
<main class="checkout-empty">
    <div class="empty-cart-card">
        <div class="empty-icon">🛒</div>
        <h2>Tu carrito está vacío</h2>
        <p>Parece que aún no has añadido ningún producto.</p>
        <a href="catalogo.php" class="btn-primary">Ver productos</a>
    </div>
</main>

<?php else: ?>
<!-- Formulario de checkout -->
<main class="checkout-container">
    <div class="checkout-grid">
        <!-- Columna izquierda: Formulario -->
        <div class="checkout-form">
            <h2>Datos de envío</h2>
            
            <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" id="checkout-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre completo *</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Ej: Juan Pérez">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required placeholder="juan@email.com">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" required placeholder="123 456 789">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="direccion">Dirección *</label>
                        <input type="text" id="direccion" name="direccion" required placeholder="Calle, número, piso">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="ciudad">Ciudad *</label>
                        <input type="text" id="ciudad" name="ciudad" required placeholder="Madrid">
                    </div>
                    <div class="form-group">
                        <label for="codigo_postal">Código postal *</label>
                        <input type="text" id="codigo_postal" name="codigo_postal" required placeholder="28001">
                    </div>
                </div>
                
                <h2 style="margin-top: 30px;">Método de pago</h2>
                
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="metodo_pago" value="tarjeta" checked>
                        <span class="payment-icon">💳</span>
                        <span class="payment-label">Tarjeta de crédito/débito</span>
                    </label>
                    
                    <label class="payment-option">
                        <input type="radio" name="metodo_pago" value="paypal">
                        <span class="payment-icon">🅿️</span>
                        <span class="payment-label">PayPal</span>
                    </label>
                    
                    <label class="payment-option">
                        <input type="radio" name="metodo_pago" value="bizum">
                        <span class="payment-icon">📱</span>
                        <span class="payment-label">Bizum</span>
                    </label>
                    
                    <label class="payment-option">
                        <input type="radio" name="metodo_pago" value="transferencia">
                        <span class="payment-icon">🏦</span>
                        <span class="payment-label">Transferencia bancaria</span>
                    </label>
                </div>
                
                <div class="card-details" id="card-details">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="card_number">Número de tarjeta</label>
                            <input type="text" id="card_number" placeholder="1234 5678 9012 3456">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="card_expiry">Fecha de caducidad</label>
                            <input type="text" id="card_expiry" placeholder="MM/AA">
                        </div>
                        <div class="form-group">
                            <label for="card_cvv">CVV</label>
                            <input type="text" id="card_cvv" placeholder="123">
                        </div>
                    </div>
                </div>
                
                <button type="submit" name="confirmar_pedido" class="btn-confirm-payment">
                    Confirmar pedido - <?= number_format($total, 2) ?> €
                </button>
            </form>
        </div>
        
        <!-- Columna derecha: Resumen del pedido -->
        <div class="checkout-summary">
            <h2>Resumen del pedido</h2>
            
            <div class="summary-items">
                <?php foreach ($items as $item): ?>
                <div class="summary-item">
                    <img src="../assets/img/productos/<?= htmlspecialchars($item['producto']['imagen']) ?>" 
                         alt="<?= htmlspecialchars($item['producto']['nombre']) ?>">
                    <div class="item-details">
                        <h4><?= htmlspecialchars($item['producto']['nombre']) ?></h4>
                        <?php 
                        $descripcion = '';
                        if ($item['variante']['talla'] && $item['variante']['talla'] != 'Único') 
                            $descripcion .= 'Talla: ' . $item['variante']['talla'] . ' ';
                        if ($item['variante']['color'] && $item['variante']['color'] != 'Estándar') 
                            $descripcion .= 'Color: ' . $item['variante']['color'];
                        if ($descripcion) echo '<p class="item-variant">' . $descripcion . '</p>';
                        ?>
                        <p class="item-price"><?= number_format($item['variante']['precio'], 2) ?> € x <?= $item['cantidad'] ?></p>
                    </div>
                    <span class="item-subtotal"><?= number_format($item['subtotal'], 2) ?> €</span>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="summary-totals">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?= number_format($subtotal, 2) ?> €</span>
                </div>
                <div class="summary-row">
                    <span>Envío</span>
                    <span><?= $envio == 0 ? 'Gratis' : number_format($envio, 2) . ' €' ?></span>
                </div>
                <?php if ($envio > 0): ?>
                <div class="summary-row free-shipping-note">
                    <span>¡Añade <?= number_format(50 - $subtotal, 2) ?> € más para envío gratis!</span>
                </div>
                <?php endif; ?>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= number_format($total, 2) ?> €</span>
                </div>
            </div>
            
            <div class="secure-payment">
                <p>🔒 Pago 100% seguro</p>
                <p>Tus datos están protegidos con encriptación SSL</p>
            </div>
        </div>
    </div>
</main>
<?php endif; ?>

<footer class="checkout-footer">
    <p>© <?= date('Y') ?> Tienda de Hinchables - Todos los derechos reservados</p>
</footer>

<script>
// Mostrar/ocultar detalles de tarjeta según método de pago
document.querySelectorAll('input[name="metodo_pago"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const cardDetails = document.getElementById('card-details');
        if (this.value === 'tarjeta') {
            cardDetails.style.display = 'block';
        } else {
            cardDetails.style.display = 'none';
        }
    });
});
</script>
</body>
</html>