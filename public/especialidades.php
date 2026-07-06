<?php
// Requerir la conexión segura a la Base de Datos de forma centralizada
require_once '../config/database.php';

try {
    // Consulta SQL optimizada para traer las especialidades activas u ordenadas alfabéticamente
    $stmt = $pdo->prepare("SELECT id, nombre, descripcion FROM especialidades ORDER BY nombre ASC");
    $stmt->execute();
    $especialidades = $stmt->fetchAll();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    $especialidades = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especialidades - Sistema Hospitalario</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos personalizados globales -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Invocación de la Barra de Navegación Reutilizable -->
    <?php include '../components/navbar.php'; ?>

    <!-- Encabezado de la Sección -->
    <section class="bg-light py-5 mb-5 border-bottom">
        <div class="container text-center py-4 fade-in-element">
            <h1 class="display-5 fw-bold text-dark">Nuestras Especialidades Médicas</h1>
            <p class="lead text-secondary max-width-600 mx-auto">Explore las diferentes ramas y unidades clínicas disponibles para su cuidado de forma preventiva y correctiva.</p>
        </div>
    </section>

    <!-- Listado Dinámico de Tarjetas -->
    <main class="container py-3">
        <?php if (empty($especialidades)): ?>
            <!-- Estado vacío controlado en caso de no haber datos en el inventario/BD -->
            <div class="text-center py-5">
                <div class="fs-1 text-muted mb-3">🩺</div>
                <h4 class="text-secondary fw-normal">Próximamente disponibles</h4>
                <p class="text-muted small">Estamos actualizando nuestro catálogo de especialidades internas en la base de datos. Vuelva pronto.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($especialidades as $esp): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 p-4 shadow-sm bg-white border-top border-primary border-4">
                            <div class="d-flex align-items-center mb-3">
                                <span class="fs-3 text-primary me-2">🔹</span>
                                <h5 class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($esp['nombre'], ENT_QUOTES, 'UTF-8'); ?></h5>
                            </div>
                            <p class="text-secondary small mb-0 flex-grow-1">
                                <?php echo nl2br(htmlspecialchars($esp['descripcion'], ENT_QUOTES, 'UTF-8')); ?>
                            </p>
                            <div class="mt-4 pt-3 border-top border-light">
                                <a href="cita.php?especialidad=<?php echo urlencode($esp['nombre']); ?>" class="btn btn-outline-primary btn-sm rounded-pill w-100">Coordinar en esta área</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- Invocación del Pie de Página Reutilizable -->
    <?php include '../components/footer.php'; ?>
</body>
</html>