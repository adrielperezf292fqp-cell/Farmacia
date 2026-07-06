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

// ==========================================
// PROCESAR ACCIONES (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- ACCIÓN: REGISTRAR BOLETA ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
        $paciente = trim($_POST['paciente_nombre']);
        $dpi      = trim($_POST['dpi_paciente']);
        $concepto = trim($_POST['concepto']);
        $monto    = floatval($_POST['monto']);
        $estado   = $_POST['estado'];

        if ($paciente !== '' && $dpi !== '' && $monto > 0) {
            try {
                $stmt = $pdo->prepare("INSERT INTO pagos (paciente_nombre, dpi_paciente, concepto, monto, estado) VALUES (:paciente, :dpi, :concepto, :monto, :estado)");
                $stmt->execute([
                    ':paciente' => $paciente,
                    ':dpi'      => $dpi,
                    ':concepto' => $concepto,
                    ':monto'    => $monto,
                    ':estado'   => $estado
                ]);
                $alerta_tipo = "success";
                $alerta_msj  = "Boleta de pago registrada exitosamente.";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj  = "Error al guardar el registro financiero.";
            }
        }
    }

    // --- ACCIÓN: CAMBIAR ESTADO DE PAGO ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'cambiar_estado') {
        $id     = intval($_POST['id']);
        $nuevo_estado = $_POST['nuevo_estado'];

        if ($id > 0 && in_array($nuevo_estado, ['Pendiente', 'Pagado', 'Anulado'])) {
            try {
                $stmt = $pdo->prepare("UPDATE pagos SET estado = :estado WHERE id = :id");
                $stmt->execute([':estado' => $nuevo_estado, ':id' => $id]);
                $alerta_tipo = "success";
                $alerta_msj  = "Estado de la boleta #" . $id . " actualizado a " . $nuevo_estado . ".";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj  = "Error al actualizar el estado financiero.";
            }
        }
    }
}

// ==========================================
// LEER REGISTROS (READ)
// ==========================================
try {
    $stmt = $pdo->query("SELECT id, paciente_nombre, dpi_paciente, concepto, monto, estado, creado_at FROM pagos ORDER BY creado_at DESC");
    $boletas = $stmt->fetchAll();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    $boletas = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Pagos - Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex">
        <?php include '../components/sidebar.php'; ?>

        <main class="p-4 w-100">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-white p-3 rounded shadow-sm">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Validación Administrativa de Pagos</h1>
                    <p class="text-secondary small mb-0">Registre y controle las boletas de cobro emitidas por consultas, hospitalizaciones o insumos farmacéuticos.</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4 btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPago">
                    💸 Emitir Nueva Boleta
                </button>
            </div>

            <?php if ($alerta_tipo !== ""): ?>
                <div class="alert alert-<?php echo $alerta_tipo; ?> alert-dismissible fade show small" role="alert">
                    <?php echo $alerta_msj; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 bg-white p-3">
                <?php if (empty($boletas)): ?>
                    <div class="text-center py-5">
                        <div class="fs-1 text-muted mb-2">💸</div>
                        <h5 class="text-secondary fw-normal">No hay movimientos contables registrados</h5>
                        <p class="text-muted small mb-0">Genere boletas para estructurar el gráfico analítico del panel de control.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th>No. Boleta</th>
                                    <th>Paciente</th>
                                    <th>DPI / Cédula</th>
                                    <th>Concepto de Cobro</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                    <th class="text-center">Cambiar Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($boletas as $b): ?>
                                    <tr>
                                        <td class="fw-bold text-secondary">#<?php echo $b['id']; ?></td>
                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($b['paciente_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-secondary"><?php echo htmlspecialchars($b['dpi_paciente'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-secondary text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($b['concepto'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="fw-bold text-dark">Q. <?php echo number_format($b['monto'], 2); ?></td>
                                        <td>
                                            <?php if ($b['estado'] === 'Pagado'): ?>
                                                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">Pagado</span>
                                            <?php elseif ($b['estado'] === 'Pendiente'): ?>
                                                <span class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill">Pendiente</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill">Anulado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <form action="pagos.php" method="POST" class="d-inline">
                                                <input type="hidden" name="accion" value="cambiar_estado">
                                                <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                                                <select name="nuevo_estado" class="form-select form-select-sm d-inline-block bg-light rounded-pill px-2" style="width: 120px;" onchange="this.form.submit()">
                                                    <option value="Pendiente" <?php echo $b['estado'] === 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                                    <option value="Pagado" <?php echo $b['estado'] === 'Pagado' ? 'selected' : ''; ?>>Pagado</option>
                                                    <option value="Anulado" <?php echo $b['estado'] === 'Anulado' ? 'selected' : ''; ?>>Anulado</option>
                                                </select>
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

    <div class="modal fade" id="modalPago" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold small text-white">Generar Comprobante de Cobro</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="pagos.php" method="POST" autocomplete="off">
                    <input type="hidden" name="accion" value="crear">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Nombre Completo del Paciente</label>
                            <input type="text" name="paciente_nombre" class="form-control bg-light" required placeholder="Ej. Carlos Mendoza">
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-medium">DPI de Identificación</label>
                                <input type="text" name="dpi_paciente" class="form-control bg-light" required placeholder="Número de documento">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-medium">Monto (Quetzales)</label>
                                <input type="number" name="monto" class="form-control bg-light" required min="0.01" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Concepto / Descripción del Pago</label>
                            <input type="text" name="concepto" class="form-control bg-light" required placeholder="Ej. Consulta externa Pediatría / Compra de insumos">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-medium">Estado Inicial</label>
                            <select name="estado" class="form-select bg-light">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Pagado">Pagado</option>
                                <option value="Anulado">Anulado</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 small" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 small">Emitir Boleta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div> </body>
</html>