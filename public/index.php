<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Sistema Hospitalario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php include '../components/navbar.php'; ?>

    <header class="bg-light py-5 border-bottom">
        <div class="container py-5 fade-in-element">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-dark mb-3">Atención Médica Moderna, Confiable y Profesional</h1>
                    <p class="lead text-secondary mb-4">Bienvenidos a nuestra plataforma digital hospitalaria. Estamos comprometidos con brindarle transparencia absoluta: consulte el inventario de nuestra farmacia en tiempo real, explore nuestras áreas de especialidad y coordine su próxima cita de manera humana, ágil y directa.</p>
                    <a href="cita.php" class="btn btn-primary btn-lg rounded-pill px-5 shadow fw-medium">Solicitar Cita Médica</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1587351021759-3e566b6af7cc?auto=format&fit=crop&w=800&q=80" alt="Instalaciones Médicas Modernas" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </header>

    <section class="container py-5">s
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Servicios Integrales a su Disposición</h2>
            <p class="text-secondary">Diseñados estratégicamente para cubrir sus requerimientos de salud y bienestar familiar.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="fs-1 text-primary mb-3">💡</div>
                    <h5 class="fw-bold text-dark">Especialidades Médicas</h5>
                    <p class="text-secondary small mb-0">Explore nuestro catálogo interactivo de ramas clínicas aprobadas y vigentes para su debida atención.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="fs-1 text-primary mb-3">💊</div>
                    <h5 class="fw-bold text-dark">Inventario Abierto</h5>
                    <p class="text-secondary small mb-0">Buscador instantáneo para verificar existencias y disponibilidad de medicamentos antes de salir de casa.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="fs-1 text-primary mb-3">🤰</div>
                    <h5 class="fw-bold text-dark">Maternidad Preferencial</h5>
                    <p class="text-secondary small mb-0">Orientación detallada sobre programas prenatales, esquemas de vacunación críticos y cuidados del lactante.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-primary text-white py-5">
        <div class="container text-center py-3">
            <div class="row g-4">
                <div class="col-md-4">
                    <h2 class="display-4 fw-bold">25+</h2>
                    <p class="text-light mb-0 fw-light">Años de Trayectoria Institucional</p>
                </div>
                <div class="col-md-4">
                    <h2 class="display-4 fw-bold">50+</h2>
                    <p class="text-light mb-0 fw-light">Especialistas Médicos Certificados</p>
                </div>
                <div class="col-md-4">
                    <h2 class="display-4 fw-bold">100k+</h2>
                    <p class="text-light mb-0 fw-light">Pacientes Atendidos con Éxito</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-5">
            <div class="col-md-6">
                <h4 class="fw-bold text-dark mb-3">Horarios Oficiales de Atención</h4>
                <p class="text-secondary">Garantizamos una cobertura estructurada para asegurar la continuidad del servicio administrativo y farmacéutico:</p>
                <ul class="list-group list-group-flush bg-transparent">
                    <li class="list-group-item bg-transparent text-secondary px-0"><strong>Consulta Externa:</strong> Lunes a Viernes — 7:00 AM a 5:00 PM</li>
                    <li class="list-group-item bg-transparent text-secondary px-0"><strong>Farmacia Interna:</strong> Sábados — 8:00 AM a 12:00 PM</li>
                    <li class="list-group-item bg-transparent text-secondary px-0 text-danger fw-medium"><strong>Administración y Citas:</strong> Domingo y Feriados — Cerrado</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h4 class="fw-bold text-dark mb-3">Convenios e Impacto</h4>
                <p class="text-secondary mb-4">Mantenemos alianzas estratégicas con las principales aseguradoras y redes médicas nacionales para optimizar el alcance de sus coberturas y la validación de boletas de pago.</p>
                <div class="bg-white p-4 rounded shadow-sm border-start border-primary border-4">
                    <p class="fst-italic text-secondary mb-0">"La transparencia del sistema web es increíble. Validar desde el buscador si la farmacia tiene el medicamento en inventario nos da una tranquilidad enorme a toda la familia."</p>
                    <span class="d-block text-primary fw-bold mt-2 small">— Testimonio de Paciente Recurrente</span>
                </div>
            </div>
        </div>
    </section>

    <?php include '../components/footer.php'; ?>
</body>
</html>