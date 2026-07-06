<?php
// 1. Bloque de Seguridad Estricta: Control de Sesiones Activas
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si la variable de sesión no existe, denegar el acceso y expulsar al intruso
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

// 2. Conexión a la Base de Datos para extraer Métricas en Tiempo Real
require_once '../config/database.php';

try {
    // Conteo total de Especialidades médicas registradas
    $stmt_esp = $pdo->query("SELECT COUNT(*) FROM especialidades");
    $total_especialidades = $stmt_esp->fetchColumn();

    // Conteo total de Medicamentos en el inventario de la farmacia
    $stmt_farm = $pdo->query("SELECT COUNT(*) FROM farmacia");
    $total_medicamentos = $stmt_farm->fetchColumn();

    // Conteo de Alertas de Stock Crítico (Medicamentos con stock igual o menor a 5 unidades)
    $stmt_stock = $pdo->query("SELECT COUNT(*) FROM farmacia WHERE stock <= 5");
    $alertas_stock = $stmt_stock->fetchColumn();

    // Conteo total de Mensajes recibidos en el Buzón de Contacto
    $stmt_msg = $pdo->query("SELECT COUNT(*) FROM contacto");
    $total_mensajes = $stmt_msg->fetchColumn();

    // Conteo de Boletas de Pago según su estado actual para el Gráfico Estadístico
    $stmt_pagos_p = $pdo->query("SELECT COUNT(*) FROM pagos WHERE estado = 'Pagado'");
    $pagos_completados = $stmt_pagos_p->fetchColumn();

    $stmt_pagos_e = $pdo->query("SELECT COUNT(*) FROM pagos WHERE estado = 'Pendiente'");
    $pagos_pendientes = $stmt_pagos_e->fetchColumn();

    $stmt_pagos_a = $pdo->query("SELECT COUNT(*) FROM pagos WHERE estado = 'Anulado'");
    $pagos_anulados = $stmt_pagos_a->fetchColumn();

} catch (\PDOException $e) {
    error_log($e->getMessage());
    $total_especialidades = $total_medicamentos = $alertas_stock = $total_mensajes = 0;
    $pagos_completados = $pagos_pendientes = $pagos_anulados = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex">
        <?php include '../components/sidebar.php'; ?>

        <main class="p-4 w-100">
            
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-white p-3 rounded shadow-sm">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Panel de Control General</h1>
                    <p class="text-secondary small mb-0">Bienvenido de nuevo, <strong><?php echo htmlspecialchars($_SESSION['admin_name'], ENT_QUOTES, 'UTF-8'); ?></strong>. Estado del sistema óptimo.</p>
                </div>
                <div class="text-secondary small fw-medium">
                    📅 Sistema Operativo 2026
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card p-4 bg-white shadow-sm h-100 border-start border-primary border-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase text-secondary small fw-bold mb-1">Especialidades</h6>
                                <h2 class="fw-bold mb-0 text-dark"><?php echo $total_especialidades; ?></h2>
                            </div>
                            <div class="fs-1 text-primary-subtle">🩺</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card p-4 bg-white shadow-sm h-100 border-start border-success border-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase text-secondary small fw-bold mb-1">Items Farmacia</h6>
                                <h2 class="fw-bold mb-0 text-dark"><?php echo $total_medicamentos; ?></h2>
                            </div>
                            <div class="fs-1 text-success-subtle">💊</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card p-4 bg-white shadow-sm h-100 border-start border-danger border-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase text-secondary small fw-bold mb-1">Stock Bajo (<=5)</h6>
                                <h2 class="fw-bold mb-0 text-danger"><?php echo $alertas_stock; ?></h2>
                            </div>
                            <div class="fs-1 text-danger-subtle">⚠️</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card p-4 bg-white shadow-sm h-100 border-start border-warning border-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase text-secondary small fw-bold mb-1">Mensajes Buzón</h6>
                                <h2 class="fw-bold mb-0 text-dark"><?php echo $total_mensajes; ?></h2>
                            </div>
                            <div class="fs-1 text-warning-subtle">✉️</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card p-4 bg-white shadow-sm h-100">
                        <h5 class="fw-bold text-dark mb-3">Resumen de Gestión y Operaciones</h5>
                        <p class="text-secondary small">Este panel muestra el volumen global de los módulos de datos estructurados activos en el servidor.</p>
                        <div class="bg-light p-3 rounded text-center small text-secondary mt-auto">
                            Utilice el menú lateral izquierdo para realizar altas, bajas, modificaciones y consultas avanzadas en cada submódulo del sistema.
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card p-4 bg-white shadow-sm h-100">
                        <h5 class="fw-bold text-dark mb-3">Estado de Boletas de Pago</h5>
                        <div style="position: relative; height:220px; width:100%">
                            <canvas id="graficoPagos"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Configuración e inyección de datos PHP hacia JavaScript de forma segura
        const ctx = document.getElementById('graficoPagos').getContext('2d');
        const graficoPagos = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pagadas', 'Pendientes', 'Anuladas'],
                datasets: [{
                    data: [
                        <?php echo $pagos_completados; ?>, 
                        <?php echo $pagos_pendientes; ?>, 
                        <?php echo $pagos_anulados; ?>
                    ],
                    backgroundColor: ['#198754', '#ffc107', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { size: 12 }
                        }
                    }
                }
            }
        });
    </script>
    
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>