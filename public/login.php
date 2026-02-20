<?php
require_once __DIR__ . '/../src/Repositories/UsuarioRepository.php';
session_start();

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario_id'])) {
    $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
    unset($_SESSION['redirect_after_login']);
    header("Location: $redirect");
    exit;
}

$error = '';
$registroExitoso = false;

// Credenciales del admin (hardcodeadas para este ejercicio)
$ADMIN_EMAIL = 'danielcreux';
$ADMIN_PASSWORD = 'danielcreux';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repo = new UsuarioRepository();
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? ''; 
    
    // Verificar si es el admin
    if ($email === $ADMIN_EMAIL && $password === $ADMIN_PASSWORD) {
        // Crear o obtener usuario admin en la BD
        $user = $repo->findByEmail($email);
        if (!$user) {
            // Crear usuario admin si no existe
            $repo->create('Administrador', $email);
            $user = $repo->findByEmail($email);
        }
        
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['es_admin'] = true; // Marcar como admin
        
        $redirect = $_SESSION['redirect_after_login'] ?? 'admin_panel.php';
        unset($_SESSION['redirect_after_login']);
        header("Location: $redirect");
        exit;
    }
    
    if (isset($_POST['accion']) && $_POST['accion'] === 'registro') {
        // Registro de nuevo usuario cliente
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        
        if ($nombre && $email) {
            // Verificar si ya existe
            $existente = $repo->findByEmail($email);
            if ($existente) {
                $error = "El email ya está registrado";
            } else {
                // Crear usuario cliente
                $repo->create($nombre, $email);
                $registroExitoso = true;
            }
        } else {
            $error = "Todos los campos son obligatorios";
        }
    } else {
        // Login de cliente normal
        $user = $repo->findByEmail($email);
        if ($user) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['es_admin'] = false;
            
            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit;
        }
        $error = "Email no encontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tienda de Hinchables</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1>Tienda de Hinchables</h1>
            <p>Bienvenido, por favor identifícate</p>
        </div>
        
        <?php if ($registroExitoso): ?>
        <div class="alert success">
            ¡Registro exitoso! Ya puedes iniciar sesión con tu email.
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>
        
        <!-- Login Form (con contraseña) -->
        <form method="POST" class="login-form" id="login-form">
            <div class="form-group">
                <label for="email">Email o usuario</label>
                <input type="text" id="email" name="email" required placeholder="usuario@email.com">
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
                <small class="form-hint">Admin: admin / admin</small>
            </div>
            
            <button type="submit" class="btn-login">
                Iniciar sesión
            </button>
        </form>
        
        <div class="login-divider">
            <span>o</span>
        </div>
        
        <!-- Register Form (solo para clientes) -->
        <form method="POST" class="register-form" id="register-form">
            <input type="hidden" name="accion" value="registro">
            
            <div class="form-group">
                <label for="reg-nombre">Nombre completo</label>
                <input type="text" id="reg-nombre" name="nombre" required placeholder="Juan Pérez">
            </div>
            
            <div class="form-group">
                <label for="reg-email">Email</label>
                <input type="email" id="reg-email" name="email" required placeholder="tu@email.com">
            </div>
            
            <button type="submit" class="btn-register">
                Crear cuenta nueva
            </button>
        </form>
        
        <div class="login-footer">
            <a href="index.php">← Seguir como invitado</a>
        </div>
    </div>
    
    <div class="login-info">
        <h2>¿Por qué registrarse?</h2>
        <ul>
            <li>✓ Historial de pedidos</li>
            <li>✓ Seguimiento de envíos</li>
            <li>✓ Ofertas exclusivas</li>
            <li>✓ Checkout más rápido</li>
        </ul>
        <p class="small">El registro es opcional. Puedes comprar como invitado.</p>
        <p class="small" style="margin-top:20px; padding:10px; background:rgba(255,255,255,0.1); border-radius:8px;">
           
        </p>
    </div>
</div>

</body>
</html>