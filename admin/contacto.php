<?php
// 1. Bloque de Seguridad Estricta
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

// 2. Conexión a la Base de Datos
require_once '../config/database.php';

$alerta_tipo = "";
$alerta_msj  = "";

// --- ACCIÓN: ELIMINAR MENSAJE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
    $id = intval($_POST['id']);
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM contacto WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $alerta_tipo = "success";
            $alerta_msj  = "Mensaje eliminado del buzón correctamente.";
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $alerta_tipo = "danger";
            $alerta_msj  = "Error interno al intentar eliminar el mensaje.";
        }
    }
}

// --- LEER MENSAJES (READ) ---
try {
    $stmt = $pdo->query("SELECT id, nombre, correo, mensaje, creado_at FROM contacto ORDER BY creado_at DESC");
    $mensajes = $stmt->fetchAll();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    $mensajes = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buzón de Contacto - Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex">
        <?php include '../components/sidebar.php'; ?>

        <main class="p-4 w-100">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-white p-3 rounded shadow-sm">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Buzón de Contacto Público</h1>
                    <p class="text-secondary small mb-0">Gestione y revise los comentarios, dudas o sugerencias institucionales enviadas por los pacientes.</p>
                </div>
            </div>

            <?php if ($alerta_tipo !== ""): ?>
                <div class="alert alert-<?php echo $alerta_tipo; ?> alert-dismissible fade show small" role="alert">
                    <?php echo $alerta_msj; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 bg-white p-3">
                <?php if (empty($mensajes)): ?>
                    <div class="text-center py-5">
                        <div class="fs-1 text-muted mb-2">✉️</div>
                        <h5 class="text-secondary fw-normal">El buzón está completamente vacío</h5>
                        <p class="text-muted small mb-0">Los mensajes que escriban en el sitio público aparecerán aquí de inmediato.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th style="width: 15%;">Fecha / Hora</th>
                                    <th style="width: 20%;">Remitente</th>
                                    <th style="width: 20%;">Correo Electrónico</th>
                                    <th>Mensaje recibido</th>
                                    <th style="width: 10%; text-align: center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mensajes as $msg): ?>
                                    <tr>
                                        <td class="text-secondary"><?php echo date('d/m/Y H:i', strtotime($msg['creado_at'])); ?></td>
                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($msg['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><a href="mailto:<?php echo $msg['correo']; ?>" class="text-decoration-none text-primary"><?php echo htmlspecialchars($msg['correo'], ENT_QUOTES, 'UTF-8'); ?></a></td>
                                        <td class="text-secondary" style="white-space: pre-line; max-width: 300px;"><?php echo htmlspecialchars($msg['mensaje'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-center">
                                            <form action="contacto.php" method="POST" onsubmit="return confirm('¿Desea eliminar de forma permanente este mensaje del buzón?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div> </body>
</html>