<?php
require_once __DIR__.'/../src/Repositories/ProductoRepository.php';
require_once __DIR__.'/../src/Repositories/VarianteRepository.php';
require_once __DIR__.'/../src/Services/CarritoService.php';

$productoRepo = new ProductoRepository();
$varianteRepo = new VarianteRepository();
$carritoService = new CarritoService();

$id = (int)($_GET['id'] ?? 0);
$producto = $productoRepo->findById($id);

if (!$producto) {
    header('Location: catalogo.php');
    exit;
}

$variantes = $varianteRepo->findByProducto($id);
$precioMin = !empty($variantes) ? min(array_column($variantes, 'precio')) : $producto['precio'];
$precioMax = !empty($variantes) ? max(array_column($variantes, 'precio')) : $producto['precio'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($producto['nombre']) ?> - Tienda de Hinchables</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="header-content">
        <h1><span>Tienda de Hinchables</span></h1>
        <div class="header-actions">
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
            <span id="cart-toggle" class="cart-icon">
                🛒 <span id="cart-count" class="cart-count"><?= $carritoService->contar() ?></span>
            </span>
        </div>
    </div>
</header>

<main class="product-detail">
    <div class="product-detail-container">
        <!-- Columna izquierda: Imagen -->
        <div class="product-gallery">
            <div class="main-image">
                <img src="../assets/img/productos/<?= htmlspecialchars($producto['imagen']) ?>" 
                     alt="<?= htmlspecialchars($producto['nombre']) ?>">
            </div>
            <div class="thumbnail-strip">
                <div class="thumbnail active">
                    <img src="../assets/img/productos/<?= htmlspecialchars($producto['imagen']) ?>" alt="">
                </div>
                <?php if (file_exists("../assets/img/productos/".pathinfo($producto['imagen'], PATHINFO_FILENAME)."-2.jpg")): ?>
                <div class="thumbnail">
                    <img src="../assets/img/productos/<?= pathinfo($producto['imagen'], PATHINFO_FILENAME) ?>-2.jpg" alt="">
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Columna derecha: Información -->
        <div class="product-info">
            <nav class="breadcrumb">
                <a href="catalogo.php">Catálogo</a> / 
                <a href="catalogo.php?categoria=<?= urlencode($producto['categoria']) ?>"><?= htmlspecialchars($producto['categoria'] ?? 'Productos') ?></a>
            </nav>
            
            <h1 class="product-title"><?= htmlspecialchars($producto['nombre']) ?></h1>
            
            <div class="product-rating">
                <div class="stars">
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star half">★</span>
                </div>
                <span class="rating-count">(24 reseñas)</span>
            </div>
            
            <div class="product-price-box">
                <?php if ($precioMin < $precioMax): ?>
                    <span class="current-price"><?= number_format($precioMin, 2) ?> € - <?= number_format($precioMax, 2) ?> €</span>
                <?php else: ?>
                    <span class="current-price"><?= number_format($precioMin, 2) ?> €</span>
                <?php endif; ?>
                <span class="original-price"><?= number_format($precioMin * 1.2, 2) ?> €</span>
                <span class="discount-badge">-20%</span>
            </div>
            
            <p class="product-description"><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
            
            <div class="product-variants">
                <?php if (!empty($variantes)): ?>
                    <div class="variant-section">
                        <label class="variant-label">Talla / Color:</label>
                        <div class="variant-options" id="variant-options">
                            <?php 
                            $tallasUnicas = array_unique(array_filter(array_column($variantes, 'talla'), function($t) { return $t && $t != 'Único'; }));
                            $coloresUnicos = array_unique(array_filter(array_column($variantes, 'color'), function($c) { return $c && $c != 'Estándar'; }));
                            ?>
                            
                            <?php if (!empty($tallasUnicas)): ?>
                            <div class="variant-group">
                                <label>Talla</label>
                                <div class="variant-buttons">
                                    <?php foreach ($tallasUnicas as $talla): ?>
                                    <button type="button" class="variant-btn talla-btn" data-talla="<?= htmlspecialchars($talla) ?>">
                                        <?= htmlspecialchars($talla) ?>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                           <?php if (!empty($coloresUnicos)): ?>
                                    <div class="variant-group">
                                        <label>Color</label>
                                        <div class="variant-buttons">
                                            <?php foreach ($coloresUnicos as $color): 
                                                $colorClass = match(strtolower($color)) {
                                                    'rojo' => 'red',
                                                    'azul' => 'blue',
                                                    'verde' => 'green',
                                                    'amarillo' => 'yellow',
                                                    'rosa' => 'pink',
                                                    'negro' => 'black',
                                                    'blanco' => 'white',
                                                    default => 'default'
                                                };
                                            ?>
                                            <button type="button" class="variant-btn color-btn <?= $colorClass ?>" 
                                                    data-color="<?= htmlspecialchars($color) ?>" 
                                                    title="<?= htmlspecialchars($color) ?>"
                                                    onclick="selectColor(this, '<?= htmlspecialchars($color) ?>')">
                                                <span class="color-dot"></span>
                                            </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                            <?php endif; ?>
                            
                            <select id="variante-select" class="variante-select-hidden">
                                <?php foreach($variantes as $v): ?>
                                <option value="<?= $v['id'] ?>" 
                                        data-talla="<?= htmlspecialchars($v['talla'] ?? '') ?>"
                                        data-color="<?= htmlspecialchars($v['color'] ?? '') ?>"
                                        data-precio="<?= $v['precio'] ?>"
                                        data-stock="<?= $v['stock'] ?>"
                                        <?= $v['stock'] <= 0 ? 'disabled' : '' ?>>
                                    <?php 
                                    $descripcion = trim(($v['talla'] ?? '') . ' ' . ($v['color'] ?? ''));
                                    echo $descripcion ?: 'Estándar';
                                    ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="variant-section">
                    <label class="variant-label">Cantidad:</label>
                    <div class="quantity-selector">
                        <button type="button" class="quantity-btn minus" onclick="decrementQuantity()">−</button>
                        <input type="number" id="cantidad" value="1" min="1" max="10" readonly>
                        <button type="button" class="quantity-btn plus" onclick="incrementQuantity()">+</button>
                    </div>
                    <span class="stock-info" id="stock-info">Stock disponible</span>
                </div>
            </div>
            
            <div class="product-actions">
                <button onclick="addToCart()" class="btn-add-to-cart">
                    <span class="btn-icon">🛒</span>
                    Agregar al carrito
                </button>
                <button class="btn-buy-now" onclick="buyNow()">
                    Comprar ahora
                </button>
            </div>
            
            <div class="product-meta">
                <div class="meta-item">
                    <span class="meta-icon">📦</span>
                    <span class="meta-text">Envío gratis a partir de 50€</span>
                </div>
                <div class="meta-item">
                    <span class="meta-icon">🔄</span>
                    <span class="meta-text">Devolución gratis 30 días</span>
                </div>
                <div class="meta-item">
                    <span class="meta-icon">🔒</span>
                    <span class="meta-text">Pago seguro</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sección de detalles adicionales -->
    <div class="product-tabs">
        <div class="tabs-header">
            <button class="tab-btn active" data-tab="descripcion">Descripción</button>
            <button class="tab-btn" data-tab="especificaciones">Especificaciones</button>
            <button class="tab-btn" data-tab="reseñas">Reseñas (24)</button>
        </div>
        <div class="tab-content active" id="tab-descripcion">
            <p><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
            <p>Perfecto para disfrutar del verano con amigos y familia. Fabricado con materiales de alta calidad y resistencia.</p>
        </div>
        <div class="tab-content" id="tab-especificaciones">
            <ul class="specs-list">
                <li><strong>Material:</strong> PVC resistente</li>
                <li><strong>Dimensiones:</strong> 120 x 80 x 30 cm</li>
                <li><strong>Peso:</strong> 2.5 kg</li>
                <li><strong>Capacidad:</strong> Hasta 80 kg</li>
                <li><strong>Incluye:</strong> Parche de reparación</li>
            </ul>
        </div>
        <div class="tab-content" id="tab-reseñas">
            <p>Sistema de reseñas próximamente...</p>
        </div>
    </div>
    
    <!-- Productos relacionados -->
    <section class="related-products">
        <h2 class="section-title">Productos relacionados</h2>
        <div class="productos">
            <?php 
            $relacionados = $productoRepo->findByCategoria($producto['categoria'] ?? '');
            $relacionados = array_filter($relacionados, function($r) use ($id) { return $r['id'] != $id; });
            $relacionados = array_slice($relacionados, 0, 4);
            
            foreach ($relacionados as $p): 
            ?>
            <div class="card">
                <div class="card-image">
                    <img src="../assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" 
                         alt="<?= htmlspecialchars($p['nombre']) ?>">
                </div>
                <div class="card-content">
                    <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                    <div class="card-precio"><?= number_format($p['precio'], 2) ?> €</div>
                    <a href="producto.php?id=<?= $p['id'] ?>" class="btn-card">Ver producto</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<!-- Cart Sidebar -->
<div class="cart-sidebar-overlay" id="cart-overlay"></div>
<div class="cart-sidebar" id="cart-sidebar">
    <div class="cart-sidebar-header">
        <h2>Tu Carrito</h2>
        <button class="close-cart" id="close-cart">&times;</button>
    </div>
    <?php include 'api/cart_sidebar_content.php'; ?>
</div>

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

<script src="../assets/js/cart_sidebar.js"></script>

<script>
// Variables globales
let variantes = <?= json_encode($variantes) ?>;
let selectedVariante = null;
let imagenesDisponibles = {}; // Para cachear imágenes disponibles

// Función para cambiar imagen por color
function changeImageByColor(color) {
    if (!color) return;
    
    const mainImage = document.querySelector('.main-image img');
    const currentSrc = mainImage.src;
    const baseName = currentSrc.substring(currentSrc.lastIndexOf('/') + 1);
    const fileName = baseName.substring(0, baseName.lastIndexOf('.'));
    
    // Obtener nombre base del producto (sin color)
    let baseProductName = fileName;
    // Eliminar posibles sufijos de color existentes
    const coloresConocidos = ['rojo', 'azul', 'verde', 'amarillo', 'rosa', 'negro', 'blanco', 'fucsia', 'naranja', 'violeta'];
    for (let c of coloresConocidos) {
        if (baseProductName.endsWith('-' + c)) {
            baseProductName = baseProductName.substring(0, baseProductName.length - c.length - 1);
            break;
        }
    }
    
    // Construir nombre de imagen para el color seleccionado
    const colorLower = color.toLowerCase();
    const newImageName = baseProductName + '-' + colorLower + '.jpg';
    const newImagePath = '../assets/img/productos/' + newImageName;
    
    // Verificar si la imagen existe
    const img = new Image();
    img.onload = function() {
        // La imagen existe, cambiarla
        mainImage.src = newImagePath;
        mainImage.setAttribute('data-color', colorLower);
        
        // Actualizar miniatura activa si existe
        document.querySelectorAll('.thumbnail').forEach((thumb, index) => {
            if (index === 1) { // Segunda miniatura (la de color)
                thumb.querySelector('img').src = newImagePath;
            }
        });
    };
    
    img.onerror = function() {
        // La imagen no existe, usar la original
        console.log('Imagen no encontrada para el color:', colorLower);
        // Si había una imagen de color previa, volver a la original
        if (mainImage.getAttribute('data-color')) {
            mainImage.src = '../assets/img/productos/' + baseProductName + '.jpg';
            mainImage.removeAttribute('data-color');
        }
    };
    
    img.src = newImagePath;
}

// Función para seleccionar color
function selectColor(btn, color) {
    // Desactivar todos los botones de color
    document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
    // Activar el botón seleccionado
    btn.classList.add('active');
    
    // Cambiar la imagen
    changeImageByColor(color);
    
    // Actualizar la selección de variante
    updateVariantSelection();
}

// Función para actualizar selección de variante
function updateVariantSelection() {
    const tallaActive = document.querySelector('.talla-btn.active')?.dataset.talla;
    const colorActive = document.querySelector('.color-btn.active')?.dataset.color;
    const select = document.getElementById('variante-select');
    
    let varianteEncontrada = false;
    
    for (let option of select.options) {
        let coincide = true;
        
        if (tallaActive && option.dataset.talla !== tallaActive) {
            coincide = false;
        }
        
        if (colorActive && option.dataset.color !== colorActive) {
            coincide = false;
        }
        
        if (coincide) {
            select.value = option.value;
            updateSelectedVariant(option.value);
            varianteEncontrada = true;
            break;
        }
    }
    
    if (!varianteEncontrada && select.options.length > 0) {
        // Si no hay variante que coincida, seleccionar la primera
        select.selectedIndex = 0;
        updateSelectedVariant(select.value);
    }
}

// Función para actualizar variante seleccionada
function updateSelectedVariant(varianteId) {
    selectedVariante = variantes.find(v => v.id == varianteId);
    if (selectedVariante) {
        const stockInfo = document.getElementById('stock-info');
        if (stockInfo) {
            stockInfo.textContent = `Stock disponible: ${selectedVariante.stock} unidades`;
        }
        
        const cantidadInput = document.getElementById('cantidad');
        if (cantidadInput) {
            cantidadInput.max = selectedVariante.stock;
            if (parseInt(cantidadInput.value) > selectedVariante.stock) {
                cantidadInput.value = selectedVariante.stock;
            }
        }
        
        // Actualizar precio mostrado
        const currentPrice = document.querySelector('.current-price');
        if (currentPrice && selectedVariante.precio) {
            currentPrice.textContent = selectedVariante.precio.toFixed(2) + ' €';
        }
    }
}

// Función para añadir al carrito
function addToCart() {
    const select = document.getElementById('variante-select');
    if (!select || !select.value) {
        alert('Por favor selecciona una variante');
        return;
    }
    
    const varianteId = select.value;
    const cantidad = document.getElementById('cantidad').value;
    
    fetch('api/cart_add.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'variante_id=' + varianteId + '&cantidad=' + cantidad
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            // Actualizar contador del carrito
            if (typeof updateCartCount === 'function') {
                updateCartCount();
            }
            
            // Recargar sidebar
            if (typeof loadCartSidebar === 'function') {
                loadCartSidebar();
            }
            
            // Abrir sidebar
            document.getElementById('cart-sidebar').classList.add('open');
            document.getElementById('cart-overlay').classList.add('open');
        } else {
            alert(data.error || 'Error al agregar al carrito');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al agregar al carrito');
    });
}

// Función para comprar ahora
function buyNow() {
    addToCart();
    setTimeout(() => {
        window.location.href = 'checkout.php';
    }, 500);
}

// Funciones de cantidad
function incrementQuantity() {
    const input = document.getElementById('cantidad');
    const max = selectedVariante ? selectedVariante.stock : 10;
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decrementQuantity() {
    const input = document.getElementById('cantidad');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('variante-select');
    if (select && select.options.length > 0) {
        select.selectedIndex = 0;
        updateSelectedVariant(select.value);
        
        // Si hay un color activo por defecto, cambiar la imagen
        const colorActive = document.querySelector('.color-btn.active');
        if (colorActive) {
            changeImageByColor(colorActive.dataset.color);
        }
    }
    
    // Configurar tabs si existen
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const tabId = this.dataset.tab;
            const tabContent = document.getElementById('tab-' + tabId);
            if (tabContent) {
                tabContent.classList.add('active');
            }
        });
    });
    
    // Configurar botones de talla
    document.querySelectorAll('.talla-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.talla-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            updateVariantSelection();
        });
    });
});
</script>
</body>
</html>