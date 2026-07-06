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
// PROCESAR ACCIONES DEL CRUD (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- ACCIÓN: CREAR NUEVA ESPECIALIDAD ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);

        if ($nombre !== '' && $descripcion !== '') {
            try {
                $stmt = $pdo->prepare("INSERT INTO especialidades (nombre, descripcion) VALUES (:nombre, :descripcion)");
                $stmt->execute([':nombre' => $nombre, ':descripcion' => $descripcion]);
                $alerta_tipo = "success";
                $alerta_msj = "Especialidad creada con éxito.";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj = (strpos($e->getMessage(), '1062') !== false) ? "Error: Esa especialidad ya existe." : "Error interno al guardar.";
            }
        } else {
            $alerta_tipo = "warning";
            $alerta_msj = "Todos los campos son obligatorios.";
        }
    }

    // --- ACCIÓN: EDITAR ESPECIALIDAD EXISTENTE ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
        $id = intval($_POST['id']);
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);

        if ($id > 0 && $nombre !== '' && $descripcion !== '') {
            try {
                $stmt = $pdo->prepare("UPDATE especialidades SET nombre = :nombre, descripcion = :descripcion WHERE id = :id");
                $stmt->execute([':nombre' => $nombre, ':descripcion' => $descripcion, ':id' => $id]);
                $alerta_tipo = "success";
                $alerta_msj = "Especialidad actualizada con éxito.";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj = "Error interno al actualizar la especialidad.";
            }
        } else {
            $alerta_tipo = "warning";
            $alerta_msj = "Campos inválidos para actualización.";
        }
    }

    // --- ACCIÓN: ELIMINAR ESPECIALIDAD ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $id = intval($_POST['id']);
        if ($id > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM especialidades WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $alerta_tipo = "success";
                $alerta_msj = "Especialidad eliminada correctamente.";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj = "No se puede eliminar la especialidad (puede estar vinculada a otros registros).";
            }
        }
    }
}

// ==========================================
// OBTENER REGISTROS DE LA BASE DE DATOS (READ)
// ==========================================
try {
    $stmt = $pdo->query("SELECT id, nombre, descripcion, creado_at FROM especialidades ORDER BY nombre ASC");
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
    <title>CRUD Especialidades - Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex">
        <?php include '../components/sidebar.php'; ?>

        <main class="p-4 w-100">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-white p-3 rounded shadow-sm">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Gestión de Especialidades Médicas</h1>
                    <p class="text-secondary small mb-0">Agregue, modifique o remueva las ramas clínicas que se muestran en el sitio público.</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4 btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCrear">
                    ➕ Nueva Especialidad
                </button>
            </div>

            <?php if ($alerta_tipo !== ""): ?>
                <div class="alert alert-<?php echo $alerta_tipo; ?> alert-dismissible fade show small" role="alert">
                    <?php echo $alerta_msj; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 bg-white p-3">
                <?php if (empty($especialidades)): ?>
                    <div class="text-center py-5">
                        <div class="fs-1 text-muted mb-2">🩺</div>
                        <h5 class="text-secondary fw-normal">No hay especialidades guardadas</h5>
                        <p class="text-muted small mb-0">Presione el botón superior para dar de alta la primera.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th style="width: 8%;">ID</th>
                                    <th style="width: 25%;">Nombre Especialidad</th>
                                    <th>Descripción de la Rama Médica</th>
                                    <th style="width: 15%; text-align: center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($especialidades as $esp): ?>
                                    <tr>
                                        <td class="fw-bold text-secondary">#<?php echo $esp['id']; ?></td>
                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($esp['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-secondary text-truncate" style="max-width: 350px;">
                                            <?php echo htmlspecialchars($esp['descripcion'], ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-sm btn-outline-warning rounded-pill px-3 py-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalEditar"
                                                        data-id="<?php echo $esp['id']; ?>"
                                                        data-nombre="<?php echo htmlspecialchars($esp['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-descripcion="<?php echo htmlspecialchars($esp['descripcion'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    Editar
                                                </button>
                                                <form action="especialidades.php" method="POST" onsubmit="return confirm('¿De verdad desea eliminar esta especialidad de forma permanente?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $esp['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1">Eliminar</button>
                                                </form>
                                            </div>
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

    <div class="modal fade" id="modalCrear" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold small text-white">Añadir Nueva Especialidad</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="especialidades.php" method="POST" autocomplete="off">
                    <input type="hidden" name="accion" value="crear">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-dark small fw-medium">Nombre de la Especialidad</label>
                            <input type="text" name="nombre" class="form-control bg-light" required placeholder="Ej. Cardiología, Pediatría">
                        </div>
                        <div class="mb-0">
                            <label class="form-label text-dark small fw-medium">Descripción General</label>
                            <textarea name="descripcion" class="form-control bg-light" rows="4" required placeholder="Escriba el alcance y enfoque de esta área médica..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 small" data-bs-toggle="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 small">Guardar Registro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning border-0">
                    <h5 class="modal-title fw-bold small text-dark">Modificar Especialidad</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="especialidades.php" method="POST" autocomplete="off">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-dark small fw-medium">Nombre de la Especialidad</label>
                            <input type="text" name="nombre" id="edit_nombre" class="form-control bg-light" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label text-dark small fw-medium">Descripción General</label>
                            <textarea name="descripcion" id="edit_descripcion" class="form-control bg-light" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 small" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 small text-dark fw-medium">Actualizar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const modalEditar = document.getElementById('modalEditar');
        if (modalEditar) {
            modalEditar.addEventListener('show.bs.modal', function (event) {
                // Botón que disparó el evento modal
                const boton = event.relatedTarget;
                
                // Extraer la información desde los atributos data-* de Bootstrap
                const id = boton.getAttribute('data-id');
                const nombre = boton.getAttribute('data-nombre');
                const descripcion = boton.getAttribute('data-descripcion');
                
                // Inyectar los valores correspondientes dentro de los inputs del formulario modal
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nombre').value = nombre;
                document.getElementById('edit_descripcion').value = descripcion;
            });
        }
    </script>
    </div> </body>
</html>