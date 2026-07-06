<?php
// Capturar si se envió una especialidad preseleccionada desde la página anterior
$esp_seleccionada = isset($_GET['especialidad']) ? trim($_GET['especialidad']) : '';

// Variable para el número telefónico de coordinación institucional (Formato Internacional)
// Cambia este número por el real de tu centro hospitalario (ej: 502XXXXXXXX para Guatemala)
$telefono_whatsapp = "50258298319"; 

$url_redireccion = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitización básica de inputs recibidos
    $nombre    = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $dpi       = isset($_POST['dpi']) ? trim($_POST['dpi']) : '';
    $telefono  = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $especialidad_form = isset($_POST['especialidad']) ? trim($_POST['especialidad']) : '';
    $motivo    = isset($_POST['motivo']) ? trim($_POST['motivo']) : '';

    // Construcción del mensaje estructurado para WhatsApp
    $mensaje = "🏥 *NUEVA SOLICITUD DE CITA WEB*\n\n";
    $mensaje .= "👤 *Paciente:* " . $nombre . "\n";
    $mensaje .= "🆔 *DPI/Identificación:* " . $dpi . "\n";
    $mensaje .= "📞 *Teléfono:* " . $telefono . "\n";
    $mensaje .= "🩺 *Especialidad Requerida:* " . $especialidad_form . "\n";
    $mensaje .= "📝 *Motivo de Consulta:* " . $motivo . "\n\n";
    $mensaje .= "_Por favor, confírmenme el horario y fecha disponible._";

    // Codificar de forma segura para usar en URLs de acuerdo a RFC 3986
    $texto_codificado = rawurlencode($mensaje);

    // Generar URL final de la API oficial de WhatsApp
    $url_redireccion = "https://wa.me/" . $telefono_whatsapp . "?text=" . $texto_codificado;
    
    // Redirección inmediata del lado del servidor
    header("Location: " . $url_redireccion);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Cita - Sistema Hospitalario</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos personalizados globales -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Invocación de la Barra de Navegación Reutilizable -->
    <?php include '../components/navbar.php'; ?>

    <main class="container py-5 fade-in-element">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card p-5 shadow-sm bg-white">
                    <div class="text-center mb-4">
                        <div class="fs-1 text-primary mb-2">📲</div>
                        <h2 class="fw-bold text-dark">Coordinación de Citas</h2>
                        <p class="text-secondary small">Complete sus datos para generar su solicitud y ser derivado automáticamente con un asesor de servicio vía WhatsApp.</p>
                    </div>

                    <form action="cita.php" method="POST" autocomplete="off">
                        <!-- Campo: Nombre Completo -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label text-dark small fw-medium">Nombre Completo del Paciente</label>
                            <input type="text" class="form-control form-control-lg bg-light" id="nombre" name="nombre" required placeholder="Ej. Juan Pérez">
                        </div>

                        <div class="row">
                            <!-- Campo: Documento de Identidad (DPI) -->
                            <div class="col-md-6 mb-3">
                                <label for="dpi" class="form-label text-dark small fw-medium">DPI / Cédula</label>
                                <input type="text" class="form-control bg-light" id="dpi" name="dpi" required placeholder="Número de documento">
                            </div>
                            <!-- Campo: Teléfono de Contacto -->
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label text-dark small fw-medium">Teléfono de Contacto</label>
                                <input type="tel" class="form-control bg-light" id="telefono" name="telefono" required placeholder="Ej. 55554444">
                            </div>
                        </div>

                        <!-- Campo: Especialidad (Escribir o preseleccionar) -->
                        <div class="mb-3">
                            <label for="especialidad" class="form-label text-dark small fw-medium">Especialidad Requerida</label>
                            <input type="text" class="form-control bg-light" id="especialidad" name="especialidad" required value="<?php echo htmlspecialchars($esp_seleccionada, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ej. Pediatría, Cardiología, Ginecología">
                        </div>

                        <!-- Campo: Motivo/Síntomas -->
                        <div class="mb-4">
                            <label for="motivo" class="form-label text-dark small fw-medium">Breve descripción del motivo de consulta</label>
                            <textarea class="form-control bg-light" id="motivo" name="motivo" rows="3" required placeholder="Escriba aquí los síntomas o consulta general..."></textarea>
                        </div>

                        <!-- Botón de Envío Transparente -->
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm fw-medium d-flex align-items-center justify-content-center gap-2">
                            <span>Continuar a WhatsApp</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-right-short" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8z"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Invocación del Pie de Página Reutilizable -->
    <?php include '../components/footer.php'; ?>
</body>
</html>