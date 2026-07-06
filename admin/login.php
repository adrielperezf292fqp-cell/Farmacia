<?php
// Iniciar la sesión de forma segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si ya está logueado, redirigir directamente al dashboard
if (isset($_SESSION['admin_logged'])) {
    header('Location: dashboard.php');
    exit;
}

// Requerir la conexión a la base de datos
require_once '../config/database.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($usuario !== '' && $password !== '') {
        try {
            // Buscar al administrador por su nombre de usuario
            $stmt = $pdo->prepare("SELECT id, usuario, password, nombre FROM admins WHERE usuario = :usuario LIMIT 1");
            $stmt->execute([':usuario' => $usuario]);
            $admin = $stmt->fetch();

            // Verificar si el usuario existe y si la contraseña coincide con el hash
            if ($admin && password_verify($password, $admin['password'])) {
                // Regenerar el ID de sesión para prevenir Session Fixation
                session_regenerate_id(true);

                // Almacenar variables de sesión seguras
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_user'] = $admin['usuario'];
                $_SESSION['admin_name'] = $admin['nombre'];

                // Redirigir al Panel de Control principal
                header('Location: dashboard.php');
                exit;
            } else {
                $error = "Credenciales incorrectas. Inténtelo de nuevo.";
            }
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $error = "Error interno del servidor al procesar el acceso.";
        }
    } else {
        $error = "Por favor, complete todos los campos obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo - Sistema Hospitalario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f0f2f5;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

    <div class="card p-4 shadow login-card bg-white border-0">
        <div class="text-center mb-4">
            <div class="fs-1 text-primary mb-2">🔐</div>
            <h4 class="fw-bold text-dark">Panel Interno</h4>
            <p class="text-secondary small">Ingrese sus credenciales de seguridad corporativas</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger small alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" autocomplete="off">
            <div class="mb-3">
                <label for="usuario" class="form-label text-dark small fw-medium">Usuario</label>
                <input type="text" class="form-control bg-light" id="usuario" name="usuario" required placeholder="Ej. admin">
            </div>
            <div class="mb-4">
                <label for="password" class="form-label text-dark small fw-medium">Contraseña</label>
                <input type="password" class="form-control bg-light" id="password" name="password" required placeholder="***">
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-medium shadow-sm">Iniciar Sesión</button>
        </form>
        
        <div class="text-center mt-4 pt-2 border-top border-light">
            <a href="../public/index.php" class="text-decoration-none small text-secondary">← Volver al Sitio Público</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>