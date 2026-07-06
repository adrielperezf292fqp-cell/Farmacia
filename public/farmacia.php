<?php
require_once '../config/database.php';

// Capturar parámetros de búsqueda y filtrado
$buscar    = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';

try {
    // 1. Obtener categorías para el menú desplegable de filtros
    $stmt_cat = $pdo->query("SELECT DISTINCT categoria FROM farmacia WHERE categoria IS NOT NULL AND categoria != '' ORDER BY categoria ASC");
    $categorias = $stmt_cat->fetchAll(PDO::FETCH_COLUMN);

    // 2. Construir la consulta dinámica con parámetros seguros (PDO)
    $sql = "SELECT nombre, descripcion, categoria, stock, imagen FROM farmacia WHERE 1=1";
    $params = [];

    if ($buscar !== '') {
        $sql .= " AND (nombre LIKE :buscar OR descripcion LIKE :buscar)";
        $params[':buscar'] = '%' . $buscar . '%';
    }

    if ($categoria !== '') {
        $sql .= " AND categoria = :categoria";
        $params[':categoria'] = $categoria;
    }

    $sql .= " ORDER BY nombre ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $medicamentos = $stmt->fetchAll();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    $medicamentos = [];
    $categorias = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmacia - Sistema Hospitalario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php include '../components/navbar.php'; ?>

    <section class="bg-light py-5 mb-4 border-bottom">
        <div class="container text-center py-4 fade-in-element">
            <h1 class="display-5 fw-bold text-dark">Consulta de Farmacia</h1>
            <p class="lead text-secondary max-width-600 mx-auto">Valide de forma transparente la disponibilidad y stock de medicamentos en nuestro inventario centralizado.</p>
        </div>
    </section>

    <main class="container py-3">
        <!-- Barra de Filtros y Búsqueda -->
        <div class="card p-4 mb-5 bg-white shadow-sm">
            <form action="farmacia.php" method="GET" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-dark small fw-medium">Buscar por nombre o componente</label>
                    <input type="text" name="buscar" class="form-control bg-light" placeholder="Ej. Paracetamol, Ibuprofeno..." value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-dark small fw-medium">Filtrar por Categoría</label>
                    <select name="categoria" class="form-select bg-light">
                        <option value="">Todas las categorías</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $categoria === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm">Buscar</button>
                </div>
            </form>
        </div>

        <!-- Renderizado de Medicamentos -->
        <?php if (empty($medicamentos)): ?>
            <div class="text-center py-5">
                <div class="fs-1 text-muted mb-3">🔍</div>
                <h4 class="text-secondary fw-normal">No se encontraron medicamentos</h4>
                <p class="text-muted small">Intente cambiando los términos de búsqueda o seleccionando otra categoría.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($medicamentos as $med): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 p-3 bg-white shadow-sm d-flex flex-column">
                            <!-- Renderizado Seguro de Imagen -->
                            <div class="bg-light rounded text-center d-flex align-items-center justify-content-center mb-3" style="height: 160px; overflow: hidden;">
                                <?php if (!empty($med['imagen']) && file_exists('../uploads/' . $med['imagen'])): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($med['imagen'], ENT_QUOTES, 'UTF-8'); ?>" alt="Medicamento" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                <?php else: ?>
                                    <span class="fs-1 text-muted">💊</span>
                                <?php endif; ?>
                            </div>
                            
                            <span class="badge bg-light text-primary align-self-start mb-2 border border-primary-subtle px-2 py-1 small"><?php echo htmlspecialchars($med['categoria'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <h6 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($med['nombre'], ENT_QUOTES, 'UTF-8'); ?></h6>
                            <p class="text-secondary text-truncate-2 small mb-3 flex-grow-1"><?php echo htmlspecialchars($med['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
                            
                            <!-- Indicador de Disponibilidad Cualitativa Exigida -->
                            <div class="pt-2 border-top border-light text-center">
                                <?php if ($med['stock'] > 5): ?>
                                    <span class="text-success fw-bold small">● Disponible en Inventario</span>
                                <?php elseif ($med['stock'] > 0): ?>
                                    <span class="text-warning fw-bold small">● Próximo a Agotarse</span>
                                <?php else: ?>
                                    <span class="text-danger fw-bold small">● Temporalmente Agotado</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include '../components/footer.php'; ?>
</body>
</html>