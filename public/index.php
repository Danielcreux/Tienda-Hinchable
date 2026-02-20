<?php
require_once __DIR__ . '/../src/Repositories/ProductoRepository.php';
require_once __DIR__ . '/../src/Services/CarritoService.php';
require_once __DIR__ . '/../src/Repositories/UsuarioRepository.php';

session_start();

$repo = new ProductoRepository();
$carritoService = new CarritoService();
$productos = $repo->findAll();
$destacados = array_slice($productos, 0, 4);

// Credenciales del admin
$ADMIN_EMAIL = 'danielcreux';
$ADMIN_PASSWORD = 'danielcreux';

// Procesar login desde el modal
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $usuarioRepo = new UsuarioRepository();
    
    // Verificar si es admin
    if ($email === $ADMIN_EMAIL && $password === $ADMIN_PASSWORD) {
        $user = $usuarioRepo->findByEmail($email);
        if (!$user) {
            $usuarioRepo->create('Administrador', $email);
            $user = $usuarioRepo->findByEmail($email);
        }
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['es_admin'] = true;
        header("Location: admin_panel.php");
        exit;
    } else {
        // Login de cliente normal
        $user = $usuarioRepo->findByEmail($email);
        if ($user) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['es_admin'] = false;
            header("Location: index.php");
            exit;
        } else {
            $loginError = "Email no encontrado";
        }
    }
}

// Procesar registro desde el modal
$registroExitoso = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_submit'])) {
    $nombre = $_POST['reg_nombre'] ?? '';
    $email = $_POST['reg_email'] ?? '';
    $usuarioRepo = new UsuarioRepository();
    
    if ($nombre && $email) {
        $existente = $usuarioRepo->findByEmail($email);
        if ($existente) {
            $loginError = "El email ya está registrado";
        } else {
            $usuarioRepo->create($nombre, $email);
            $registroExitoso = true;
        }
    } else {
        $loginError = "Todos los campos son obligatorios";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Hinchables</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/login-modal.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="header-content">
        <h1><img src="../assets/img/icons/logo.png" alt="Logo" style="height: 40px; vertical-align: middle;"> <span>Tienda de Hinchables</span></h1>
        <div class="header-actions">
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span class="user-info">
                    👤 <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
                    <?php if (isset($_SESSION['es_admin']) && $_SESSION['es_admin']): ?>
                        <a href="admin_panel.php" class="admin-link">(Admin)</a>
                    <?php endif; ?>
                </span>
                <a href="logout.php" class="logout-link">Salir</a>
            <?php else: ?>
                <span id="login-toggle" class="login-link">Iniciar sesión</span>
            <?php endif; ?>
            <span id="cart-toggle" class="cart-icon">
                🛒 <span id="cart-count" class="cart-count"><?= $carritoService->contar() ?></span>
            </span>
        </div>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <h2>Vive el verano</h2>
        <p>Productos premium para piscina y playa</p>
        <a href="catalogo.php" class="btn">Explorar productos</a>
    </div>
</section>

<section class="productos">
<?php foreach ($destacados as $p): ?>
    <div class="card">
        <div class="card-image">
            <img src="../assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
        </div>
        <div class="card-content">
            <h3><?= htmlspecialchars($p['nombre']) ?></h3>
            <div class="card-precio"><?= number_format($p['precio'],2) ?> €</div>
            <a href="producto.php?id=<?= $p['id'] ?>" class="btn-card">Ver producto</a>
        </div>
    </div>
<?php endforeach; ?>
</section>

<!-- MODAL DE LOGIN/REGISTRO -->
<div id="login-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Bienvenido</h2>
            <span class="close-modal">&times;</span>
        </div>
        
        <?php if ($loginError): ?>
        <div class="alert error"><?= htmlspecialchars($loginError) ?></div>
        <?php endif; ?>
        
        <?php if ($registroExitoso): ?>
        <div class="alert success">¡Registro exitoso! Ya puedes iniciar sesión.</div>
        <?php endif; ?>
        
        <!-- Tabs -->
        <div class="modal-tabs">
            <button class="tab-btn active" id="login-tab-btn">Iniciar sesión</button>
            <button class="tab-btn" id="register-tab-btn">Crear cuenta</button>
        </div>
        
        <!-- Login Form -->
        <div id="login-form" class="tab-pane active">
            <form method="POST" action="index.php">
                <input type="hidden" name="login_submit" value="1">

                <div class="form-group">
                    <label for="login-email">Email o usuario</label>
                    <input type="text" id="login-email" name="email" required placeholder="tu@email.com">
                </div>

                <div class="form-group">
                    <label for="login-password">Contraseña</label>
                    <input type="password" id="login-password" name="password" required placeholder="••••••••">
                </div>

                <button type="submit" class="btn-submit">Iniciar sesión</button>

               
            </form>
        </div>
        
        <!-- Register Form -->
        <div id="register-form" class="tab-pane">
            <form method="POST" action="index.php">
                <input type="hidden" name="register_submit" value="1">
                
                <div class="form-group">
                    <label for="reg-nombre">Nombre completo</label>
                    <input type="text" id="reg-nombre" name="reg_nombre" required placeholder="Ej: Juan Pérez">
                </div>
                
                <div class="form-group">
                    <label for="reg-email">Email</label>
                    <input type="email" id="reg-email" name="reg_email" required placeholder="tu@email.com">
                </div>
                
                <button type="submit" class="btn-submit">Crear cuenta</button>
                
                <p class="register-note">Al registrarte podrás ver tu historial de pedidos y agilizar tus compras.</p>
            </form>
        </div>
        
        <div class="modal-footer">
            <p>¿Prefieres comprar como invitado? <a href="#" class="close-modal-link">Continuar sin cuenta</a></p>
        </div>
    </div>
</div>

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
            <h3> <img src="../assets/img/icons/logo.png" alt="Logo" style="height: 40px; vertical-align: middle;"> Tienda de Hinchables</h3>
            <p>Tu mejor opción para el verano</p>
        </div>
        <div class="footer-section">
            <h4>Enlaces rápidos</h4>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="catalogo.php">Catálogo</a></li>
                <li><a href="#" onclick="openLoginModal()">Iniciar sesión</a></li>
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
// Modal functionality
const modal = document.getElementById('login-modal');
const loginToggle = document.getElementById('login-toggle');
const closeModal = document.querySelector('.close-modal');
const closeModalLinks = document.querySelectorAll('.close-modal-link');

// Tabs
const loginTabBtn = document.getElementById('login-tab-btn');
const registerTabBtn = document.getElementById('register-tab-btn');
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');

// Abrir modal
if (loginToggle) {
    loginToggle.addEventListener('click', function() {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Prevenir scroll
    });
}

// Función global para abrir modal
window.openLoginModal = function() {
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
};

// Cerrar modal
function closeModalFunc() {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

closeModal.addEventListener('click', closeModalFunc);
closeModalLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        closeModalFunc();
    });
});

// Cerrar al hacer click fuera del modal
window.addEventListener('click', function(e) {
    if (e.target === modal) {
        closeModalFunc();
    }
});

// Tabs functionality
loginTabBtn.addEventListener('click', function() {
    loginTabBtn.classList.add('active');
    registerTabBtn.classList.remove('active');
    loginForm.classList.add('active');
    registerForm.classList.remove('active');
});

registerTabBtn.addEventListener('click', function() {
    registerTabBtn.classList.add('active');
    loginTabBtn.classList.remove('active');
    registerForm.classList.add('active');
    loginForm.classList.remove('active');
});

// Si hay error de login, abrir modal automáticamente
<?php if ($loginError): ?>
window.onload = function() {
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
};
<?php endif; ?>

// Si hay registro exitoso, abrir modal y mostrar tab de login
<?php if ($registroExitoso): ?>
window.onload = function() {
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
    // Mostrar tab de login
    loginTabBtn.click();
};
<?php endif; ?>

// Tecla ESC para cerrar
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal.style.display === 'block') {
        closeModalFunc();
    }
});
</script>
</body>
</html>