<?php
require_once '../config/database.php';

$alerta_tipo = "";
$alerta_msj  = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo  = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

    if ($nombre !== '' && $correo !== '' && $mensaje !== '') {
        try {
            // Inserción segura preparada para mitigar inyecciones SQL
            $stmt = $pdo->prepare("INSERT INTO contacto (nombre, correo, mensaje, creado_at) VALUES (:nombre, :correo, :mensaje, NOW())");
            $stmt->execute([
                ':nombre'  => $nombre,
                ':correo'  => $correo,
                ':mensaje' => $mensaje
            ]);
            $alerta_tipo = "success";
            $alerta_msj  = "¡Mensaje enviado con éxito! Nuestro equipo administrativo evaluará su caso y le responderá a la brevedad.";
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            $alerta_tipo = "danger";
            $alerta_msj  = "Hubo un problema interno al procesar el envío. Por favor, inténtelo de nuevo.";
        }
    } else {
        $alerta_tipo = "warning";
        $alerta_msj  = "Todos los campos del formulario son estrictamente obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Sistema Hospitalario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php include '../components/navbar.php'; ?>

    <main class="container py-5 fade-in-element">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card p-5 bg-white shadow-sm">
                    <div class="text-center mb-4">
                        <div class="fs-1 text-primary mb-2">✉️</div>
                        <h2 class="fw-bold text-dark">Buzón de Contacto</h2>
                        <p class="text-secondary small">Envíe sus dudas, sugerencias o comentarios corporativos directamente a nuestro departamento de gestión administrativa.</p>
                    </div>

                    <!-- Renderizado Dinámico de Alertas del Servidor -->
                    <?php if ($alerta_tipo !== ""): ?>
                        <div class="alert alert-<?php echo $alerta_tipo; ?> alert-dismissible fade show small" role="alert">
                            <?php echo $alerta_msj; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="contacto.php" method="POST" autocomplete="off">
                        <div class="mb-3">
                            <label for="nombre" class="form-label text-dark small fw-medium">Nombre Completo</label>
                            <input type="text" class="form-control bg-light" id="nombre" name="nombre" required placeholder="Ej. Ana Gómez">
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="form-label text-dark small fw-medium">Correo Electrónico</label>
                            <input type="email" class="form-control bg-light" id="correo" name="correo" required placeholder="nombre@correo.com">
                        </div>
                        <div class="mb-4">
                            <label for="mensaje" class="form-label text-dark small fw-medium">Mensaje / Comentario</label>
                            <textarea class="form-control bg-light" id="mensaje" name="mensaje" rows="4" required placeholder="Escriba aquí los detalles de su mensaje..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm fw-medium">Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>
</body>
</html>