<?php
require_once __DIR__.'/../src/Middleware/AuthMiddleware.php';
require_once __DIR__.'/../src/Repositories/ProductoRepository.php';
require_once __DIR__.'/../src/Repositories/VarianteRepository.php';
require_once __DIR__.'/../src/Repositories/PedidoRepository.php';
require_once __DIR__.'/../src/Repositories/UsuarioRepository.php';

// Usar el middleware de admin
AuthMiddleware::checkAdmin();

$productoRepo = new ProductoRepository();
$varianteRepo = new VarianteRepository();
$pedidoRepo = new PedidoRepository();
$usuarioRepo = new UsuarioRepository();

// Obtener datos
$productos = $productoRepo->findAll();
$pedidosRecientes = $pedidoRepo->findAll(10); // Ahora funciona con el nuevo método
$usuarios = $usuarioRepo->findAll();
$estadisticas = $pedidoRepo->getEstadisticas();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'crear_producto':
                $data = [
                    'nombre' => $_POST['nombre'],
                    'descripcion' => $_POST['descripcion'],
                    'precio' => (float)$_POST['precio'],
                    'stock' => (int)$_POST['stock'],
                    'categoria_id' => (int)$_POST['categoria_id'],
                    'imagen' => $_POST['imagen']
                ];
                $productoRepo->create($data);
                $mensaje = "Producto creado correctamente";
                break;
                
            case 'eliminar_producto':
                $productoRepo->delete((int)$_POST['producto_id']);
                $mensaje = "Producto eliminado";
                break;
                
            case 'actualizar_estado_pedido':
                $pedidoRepo->updateEstado((int)$_POST['pedido_id'], $_POST['estado']);
                $mensaje = "Estado del pedido actualizado";
                break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">

<div class="admin-container">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h2> <img src="../assets/img/icons/logo.png" alt="Logo" style="height: 40px; vertical-align: middle;">Admin Panel</h2>
            <p>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Admin') ?></p>
        </div>
        <nav class="admin-nav">
            <a href="#dashboard" class="active" data-tab="dashboard">
                 Dashboard
            </a>
            <a href="#productos" data-tab="productos">
                 Productos
            </a>
            <a href="#variantes" data-tab="variantes">
                Variantes
            </a>
            <a href="#pedidos" data-tab="pedidos">
                 Pedidos
            </a>
            <a href="#usuarios" data-tab="usuarios">
                 Usuarios
            </a>
            <a href="logout.php" class="logout-link">
                Cerrar sesión
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <h1>Panel de Control</h1>
            <div class="admin-actions">
                <button class="btn-refresh" onclick="location.reload()">⟳ Actualizar</button>
                <a href="../public/index.php" target="_blank" class="btn-view-site">Ver tienda</a>
            </div>
        </header>

        <?php if (isset($mensaje)): ?>
        <div class="alert success">
            <?= htmlspecialchars($mensaje) ?>
        </div>
        <?php endif; ?>

        <!-- Dashboard Tab -->
        <div id="dashboard" class="admin-tab active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-info">
                        <h3>Total Productos</h3>
                        <p class="stat-number"><?= count($productos) ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-info">
                        <h3>Pedidos Hoy</h3>
                        <p class="stat-number"><?= $estadisticas['pedidos_hoy'] ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <h3>Ventas Hoy</h3>
                        <p class="stat-number"><?= number_format($estadisticas['ventas_hoy'], 2) ?> €</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3>Pedidos Pendientes</h3>
                        <p class="stat-number"><?= $estadisticas['pedidos_pendientes'] ?></p>
                    </div>
                </div>
            </div>

            <div class="recent-orders">
                <h2>Pedidos Recientes</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidosRecientes as $p): ?>
                        <tr>
                            <td>#<?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['usuario_email'] ?? 'Invitado') ?></td>
                            <td><?= number_format($p['total'], 2) ?> €</td>
                            <td>
                                <span class="badge <?= $p['estado'] ?>"><?= $p['estado'] ?></span>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($p['fecha'])) ?></td>
                            <td>
                                <button class="btn-small" onclick="verPedido(<?= $p['id'] ?>)">Ver</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Productos Tab -->
        <div id="productos" class="admin-tab">
            <div class="tab-header">
                <h2>Gestión de Productos</h2>
                <button class="btn-primary" onclick="openModal('nuevo-producto')">+ Nuevo Producto</button>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td>#<?= $p['id'] ?></td>
                        <td>
                            <img src="../assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" 
                                 alt="<?= htmlspecialchars($p['nombre']) ?>" 
                                 class="table-thumb">
                        </td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= number_format($p['precio'], 2) ?> €</td>
                        <td><?= $p['stock'] ?></td>
                        <td><?= htmlspecialchars($p['categoria'] ?? 'Sin categoría') ?></td>
                        <td>
                            <button class="btn-icon" title="Editar" onclick="editarProducto(<?= $p['id'] ?>)">✏️</button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="accion" value="eliminar_producto">
                                <input type="hidden" name="producto_id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn-icon" title="Eliminar" onclick="return confirm('¿Eliminar producto?')">🗑️</button>
                            </form>
                            <a href="producto.php?id=<?= $p['id'] ?>" target="_blank" class="btn-icon" title="Ver">👁️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Variantes Tab -->
        <div id="variantes" class="admin-tab">
            <div class="tab-header">
                <h2>Gestión de Variantes</h2>
                <p>Selecciona un producto para gestionar sus variantes</p>
            </div>
            
            <div class="variantes-grid">
                <?php foreach ($productos as $p): 
                    $variantes = $varianteRepo->findByProducto($p['id']);
                ?>
                <div class="producto-variantes-card">
                    <div class="card-header">
                        <img src="../assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="">
                        <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                    </div>
                    <div class="variantes-list">
                        <?php foreach ($variantes as $v): ?>
                        <div class="variante-item">
                            <span class="variante-desc">
                                <?php 
                                $desc = [];
                                if ($v['talla'] && $v['talla'] != 'Único') $desc[] = 'Talla: ' . $v['talla'];
                                if ($v['color'] && $v['color'] != 'Estándar') $desc[] = 'Color: ' . $v['color'];
                                echo !empty($desc) ? implode(' - ', $desc) : 'Estándar';
                                ?>
                            </span>
                            <span class="variante-precio"><?= number_format($v['precio'], 2) ?> €</span>
                            <span class="variante-stock">Stock: <?= $v['stock'] ?></span>
                            <button class="btn-small" onclick="editarVariante(<?= $v['id'] ?>)">Editar</button>
                        </div>
                        <?php endforeach; ?>
                        <button class="btn-add-variante" onclick="agregarVariante(<?= $p['id'] ?>)">+ Añadir variante</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Pedidos Tab -->
        <div id="pedidos" class="admin-tab">
            <div class="tab-header">
                <h2>Gestión de Pedidos</h2>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $todosPedidos = $pedidoRepo->findAll();
                    foreach ($todosPedidos as $p): 
                    ?>
                    <tr>
                        <td>#<?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['usuario_email'] ?? 'Invitado') ?></td>
                        <td><?= number_format($p['total'], 2) ?> €</td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="accion" value="actualizar_estado_pedido">
                                <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">
                                <select name="estado" onchange="this.form.submit()" class="estado-select">
                                    <option value="pendiente" <?= $p['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                    <option value="procesando" <?= $p['estado'] == 'procesando' ? 'selected' : '' ?>>Procesando</option>
                                    <option value="enviado" <?= $p['estado'] == 'enviado' ? 'selected' : '' ?>>Enviado</option>
                                    <option value="entregado" <?= $p['estado'] == 'entregado' ? 'selected' : '' ?>>Entregado</option>
                                    <option value="cancelado" <?= $p['estado'] == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                </select>
                            </form>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($p['fecha'])) ?></td>
                        <td>
                            <button class="btn-small" onclick="verPedido(<?= $p['id'] ?>)">Ver detalles</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Usuarios Tab -->
        <div id="usuarios" class="admin-tab">
            <div class="tab-header">
                <h2>Gestión de Usuarios</h2>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nombre']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <button class="btn-small" onclick="verUsuario(<?= $u['id'] ?>)">Ver pedidos</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Modal para nuevo producto -->
<div id="modal-nuevo-producto" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Crear Nuevo Producto</h2>
            <span class="close-modal" onclick="cerrarModal('nuevo-producto')">&times;</span>
        </div>
        <form method="POST">
            <input type="hidden" name="accion" value="crear_producto">
            
            <div class="form-group">
                <label>Nombre del producto</label>
                <input type="text" name="nombre" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" rows="4" required></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Precio (€)</label>
                    <input type="number" name="precio" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Categoría</label>
                <select name="categoria_id" required>
                    <option value="1">Flotadores</option>
                    <option value="2">Piscinas</option>
                    <option value="3">Seguridad</option>
                    <option value="4">Juguetes</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Nombre de imagen (ej: producto.jpg)</label>
                <input type="text" name="imagen" required>
            </div>
            
            <button type="submit" class="btn-primary">Crear Producto</button>
        </form>
    </div>
</div>

<script>
// Tabs functionality
document.querySelectorAll('.admin-nav a').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const tabId = link.dataset.tab;
        
        document.querySelectorAll('.admin-nav a').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
        
        document.querySelectorAll('.admin-tab').forEach(tab => tab.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
    });
});

// Modal functions
function openModal(modalId) {
    document.getElementById('modal-' + modalId).style.display = 'block';
}

function cerrarModal(modalId) {
    document.getElementById('modal-' + modalId).style.display = 'none';
}

function editarProducto(id) {
    alert('Funcionalidad de edición próximamente');
}

function editarVariante(id) {
    alert('Funcionalidad de edición próximamente');
}

function agregarVariante(productoId) {
    alert('Funcionalidad para agregar variante a producto ' + productoId);
}

function verPedido(id) {
    alert('Ver detalles del pedido #' + id);
}

function verUsuario(id) {
    alert('Ver pedidos del usuario #' + id);
}

// Cerrar modal al hacer click fuera
window.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal')) {
        e.target.style.display = 'none';
    }
});
</script>
</body>
</html>