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

// RUTA FÍSICA PARA SUBIR IMÁGENES
$directorio_subida = '../uploads/';

// ==========================================
// PROCESAR ACCIONES DEL CRUD (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- ACCIÓN: CREAR MEDICAMENTO ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
        $nombre      = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $categoria   = trim($_POST['categoria']);
        $stock       = intval($_POST['stock']);
        $nombre_imagen = null;

        // Procesar subida de imagen si existe
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES['imagen']['tmp_name'];
            $file_name = $_FILES['imagen']['name'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Extensiones permitidas por seguridad
            $ext_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $ext_permitidas)) {
                // Crear un nombre único para evitar que se sobreescriban
                $nombre_imagen = time() . '_' . uniqid() . '.' . $file_ext;
                $ruta_final = $directorio_subida . $nombre_imagen;
                
                if (!move_uploaded_file($file_tmp, $ruta_final)) {
                    $nombre_imagen = null; // Falla al mover archivo
                }
            }
        }

        if ($nombre !== '' && $categoria !== '') {
            try {
                $stmt = $pdo->prepare("INSERT INTO farmacia (nombre, descripcion, categoria, stock, imagen) VALUES (:nombre, :descripcion, :categoria, :stock, :imagen)");
                $stmt->execute([
                    ':nombre'      => $nombre,
                    ':descripcion' => $descripcion,
                    ':categoria'   => $categoria,
                    ':stock'       => $stock,
                    ':imagen'      => $nombre_imagen
                ]);
                $alerta_tipo = "success";
                $alerta_msj  = "Medicamento agregado al inventario.";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj  = "Error al guardar el medicamento.";
            }
        }
    }

    // --- ACCIÓN: EDITAR MEDICAMENTO ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
        $id          = intval($_POST['id']);
        $nombre      = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $categoria   = trim($_POST['categoria']);
        $stock       = intval($_POST['stock']);
        $imagen_actual = $_POST['imagen_actual'];
        $nombre_imagen = $imagen_actual; // Mantener la actual por defecto

        // Validar si subieron una nueva foto
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES['imagen']['tmp_name'];
            $file_name = $_FILES['imagen']['name'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $ext_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $ext_permitidas)) {
                $nombre_imagen = time() . '_' . uniqid() . '.' . $file_ext;
                if (move_uploaded_file($file_tmp, $directorio_subida . $nombre_imagen)) {
                    // Eliminar la foto vieja del servidor si existía para no acumular basura
                    if (!empty($imagen_actual) && file_exists($directorio_subida . $imagen_actual)) {
                        @unlink($directorio_subida . $imagen_actual);
                    }
                } else {
                    $nombre_imagen = $imagen_actual;
                }
            }
        }

        if ($id > 0 && $nombre !== '' && $categoria !== '') {
            try {
                $stmt = $pdo->prepare("UPDATE farmacia SET nombre = :nombre, descripcion = :descripcion, categoria = :categoria, stock = :stock, imagen = :imagen WHERE id = :id");
                $stmt->execute([
                    ':nombre'      => $nombre,
                    ':descripcion' => $descripcion,
                    ':categoria'   => $categoria,
                    ':stock'       => $stock,
                    ':imagen'      => $nombre_imagen,
                    ':id'          => $id
                ]);
                $alerta_tipo = "success";
                $alerta_msj  = "Medicamento actualizado correctamente.";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj  = "Error interno al actualizar.";
            }
        }
    }

    // --- ACCIÓN: ELIMINAR MEDICAMENTO ---
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $id = intval($_POST['id']);
        if ($id > 0) {
            try {
                // Primero traer el nombre de la imagen para borrar el archivo físico
                $stmt_img = $pdo->prepare("SELECT imagen FROM farmacia WHERE id = :id");
                $stmt_img->execute([':id' => $id]);
                $img_name = $stmt_img->fetchColumn();

                if (!empty($img_name) && file_exists($directorio_subida . $img_name)) {
                    @unlink($directorio_subida . $img_name);
                }

                // Eliminar el registro de la Base de Datos
                $stmt = $pdo->prepare("DELETE FROM farmacia WHERE id = :id");
                $stmt->execute([':id' => $id]);
                
                $alerta_tipo = "success";
                $alerta_msj  = "Medicamento eliminado del inventario.";
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                $alerta_tipo = "danger";
                $alerta_msj  = "Error al eliminar el registro.";
            }
        }
    }
}

// ==========================================
// LEER MEDICAMENTOS (READ)
// ==========================================
try {
    $stmt = $pdo->query("SELECT id, nombre, descripcion, categoria, stock, imagen FROM farmacia ORDER BY nombre ASC");
    $inventario = $stmt->fetchAll();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    $inventario = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Farmacia - Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex">
        <?php include '../components/sidebar.php'; ?>

        <main class="p-4 w-100">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-white p-3 rounded shadow-sm">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Inventario Abierto de Farmacia</h1>
                    <p class="text-secondary small mb-0">Gestione el stock físico y catálogo cualitativo de medicamentos del hospital.</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4 btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCrear">
                    ➕ Nuevo Medicamento
                </button>
            </div>

            <?php if ($alerta_tipo !== ""): ?>
                <div class="alert alert-<?php echo $alerta_tipo; ?> alert-dismissible fade show small" role="alert">
                    <?php echo $alerta_msj; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 bg-white p-3">
                <?php if (empty($inventario)): ?>
                    <div class="text-center py-5">
                        <div class="fs-1 text-muted mb-2">💊</div>
                        <h5 class="text-secondary fw-normal">No hay medicamentos registrados</h5>
                        <p class="text-muted small mb-0">Agregue insumos para habilitar el buscador cualitativo público.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th>Imagen</th>
                                    <th>Nombre</th>
                                    <th>Categoría</th>
                                    <th>Descripción</th>
                                    <th>Stock</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inventario as $med): ?>
                                    <tr>
                                        <td style="width: 70px;">
                                            <?php if (!empty($med['imagen']) && file_exists($directorio_subida . $med['imagen'])): ?>
                                                <img src="../uploads/<?php echo $med['imagen']; ?>" class="rounded border" style="width: 50px; height: 50px; object-fit: contain;">
                                            <?php else: ?>
                                                <div class="bg-light rounded border text-center d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 20px;">💊</div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($med['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><span class="badge bg-light text-primary border border-primary-subtle px-2 py-1"><?php echo htmlspecialchars($med['categoria'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                        <td class="text-secondary text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($med['descripcion'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="fw-bold"><?php echo $med['stock']; ?> u.</td>
                                        <td>
                                            <?php if ($med['stock'] > 5): ?>
                                                <span class="text-success fw-medium">Disponible</span>
                                            <?php elseif ($med['stock'] > 0): ?>
                                                <span class="text-warning fw-medium">Crítico</span>
                                            <?php else: ?>
                                                <span class="text-danger fw-medium">Agotado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-sm btn-outline-warning rounded-pill px-3" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalEditar"
                                                        data-id="<?php echo $med['id']; ?>"
                                                        data-nombre="<?php echo htmlspecialchars($med['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-categoria="<?php echo htmlspecialchars($med['categoria'], ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-stock="<?php echo $med['stock']; ?>"
                                                        data-imagen="<?php echo $med['imagen']; ?>"
                                                        data-descripcion="<?php echo htmlspecialchars($med['descripcion'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    Editar
                                                </button>
                                                <form action="farmacia.php" method="POST" onsubmit="return confirm('¿Eliminar este medicamento?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $med['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Borrar</button>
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
                    <h5 class="modal-title fw-bold small text-white">Dar de Alta Medicamento</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="farmacia.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                    <input type="hidden" name="accion" value="crear">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Nombre Comercial / Genérico</label>
                            <input type="text" name="nombre" class="form-control bg-light" required placeholder="Ej. Ibuprofeno 400mg">
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-medium">Categoría</label>
                                <input type="text" name="categoria" class="form-control bg-light" required placeholder="Ej. Analgésicos">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-medium">Stock Inicial</label>
                                <input type="number" name="stock" class="form-control bg-light" required min="0" value="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Fotografía del Fármaco</label>
                            <input type="file" name="imagen" class="form-control bg-light" accept="image/*">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-medium">Descripción / Indicaciones</label>
                            <textarea name="descripcion" class="form-control bg-light" rows="3" placeholder="Fórmula o indicaciones básicas..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 small" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 small">Guardar Insumo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning border-0">
                    <h5 class="modal-title fw-bold small text-dark">Modificar Fármaco</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="farmacia.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="imagen_actual" id="edit_imagen_actual">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Nombre del Insumo</label>
                            <input type="text" name="nombre" id="edit_nombre" class="form-control bg-light" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-medium">Categoría</label>
                                <input type="text" name="categoria" id="edit_categoria" class="form-control bg-light" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-medium">Stock Físico</label>
                                <input type="number" name="stock" id="edit_stock" class="form-control bg-light" required min="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Reemplazar Fotografía (Opcional)</label>
                            <input type="file" name="imagen" class="form-control bg-light" accept="image/*">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-medium">Descripción</label>
                            <textarea name="descripcion" id="edit_descripcion" class="form-control bg-light" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 small" data-bs-toggle="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 small text-dark fw-medium">Actualizar</button>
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
                const boton = event.relatedTarget;
                
                document.getElementById('edit_id').value = boton.getAttribute('data-id');
                document.getElementById('edit_nombre').value = boton.getAttribute('data-nombre');
                document.getElementById('edit_categoria').value = boton.getAttribute('data-categoria');
                document.getElementById('edit_stock').value = boton.getAttribute('data-stock');
                document.getElementById('edit_imagen_actual').value = boton.getAttribute('data-imagen');
                document.getElementById('edit_descripcion').value = boton.getAttribute('data-descripcion');
            });
        }
    </script>
    </div> </body>
</html>