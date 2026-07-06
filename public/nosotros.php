<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros - Sistema Hospitalario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php include '../components/navbar.php'; ?>

    <section class="bg-light py-5 mb-5 border-bottom">
        <div class="container text-center py-4 fade-in-element">
            <h1 class="display-5 fw-bold text-dark">Nuestra Institución</h1>
            <p class="lead text-secondary max-width-600 mx-auto">Conozca la historia, los principios y el equipo humano detrás de nuestra infraestructura de salud.</p>
        </div>
    </section>

    <main class="container py-3">
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card h-100 p-4 shadow-sm bg-white">
                    <h3 class="fw-bold mb-3">🎯 Nuestra Misión</h3>
                    <p class="text-secondary mb-0">Proveer servicios médicos de excelencia y alta complejidad tecnológica, garantizando una atención digna, transparente y con altos estándares de calidad humana para la preservación de la salud y la vida de nuestra comunidad.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 p-4 shadow-sm bg-white">
                    <h3 class="fw-bold mb-3">👁️ Nuestra Visión</h3>
                    <p class="text-secondary mb-0">Ser la institución hospitalaria líder y referente a nivel regional para el año 2030, reconocida por la modernización de sus sistemas digitales, transparencia informativa en insumos farmacéuticos y calidez profesional.</p>
                </div>
            </div>
        </div>

        <div class="mb-5">
            <h3 class="fw-bold text-center text-dark mb-4">Valores Institucionales</h3>
            <div class="row g-4 text-center">
                <div class="col-lg-3 col-md-6">
                    <div class="bg-white p-4 rounded shadow-sm h-100">
                        <div class="fs-2 mb-2">🤝</div>
                        <h6 class="fw-bold text-dark">Integridad</h6>
                        <p class="text-secondary small mb-0">Actuamos con honestidad, ética profesional y absoluta transparencia en cada proceso.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="bg-white p-4 rounded shadow-sm h-100">
                        <div class="fs-2 mb-2">❤️</div>
                        <h6 class="fw-bold text-dark">Empatía</h6>
                        <p class="text-secondary small mb-0">Comprendemos y priorizamos las necesidades emocionales y físicas de nuestros pacientes.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="bg-white p-4 rounded shadow-sm h-100">
                        <div class="fs-2 mb-2">🔬</div>
                        <h6 class="fw-bold text-dark">Innovación</h6>
                        <p class="text-secondary small mb-0">Adoptamos herramientas tecnológicas avanzadas para agilizar la gestión hospitalaria.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="bg-white p-4 rounded shadow-sm h-100">
                        <div class="fs-2 mb-2">🏅</div>
                        <h6 class="fw-bold text-dark">Excelencia</h6>
                        <p class="text-secondary small mb-0">Buscamos de manera continua los más altos niveles de desempeño clínico y quirúrgico.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-width-800 mx-auto pt-4">
            <h3 class="fw-bold text-center text-dark mb-4">Preguntas Frecuentes (FAQ)</h3>
            <div class="accordion shadow-sm rounded" id="faqAccordion">
                
                <div class="accordion-item border-0 mb-2 rounded">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button bg-white text-dark fw-medium rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            ¿Cómo puedo validar si un medicamento está disponible?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary bg-white small pt-0">
                            Puede dirigirse a nuestra sección pública de <strong>Farmacia</strong> en este menú superior, donde encontrará un buscador cualitativo para ingresar el nombre del medicamento y validar de forma inmediata si contamos con stock disponible.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 mb-2 rounded">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed bg-white text-dark fw-medium rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            ¿Qué costo tiene el proceso de agendación de citas por la web?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary bg-white small pt-0">
                            La coordinación, llenado del formulario web y derivación automatizada a nuestro canal de WhatsApp es <strong>completamente gratuita</strong>. Los costos de la consulta correspondiente varían según la especialidad seleccionada y se cancelan al coordinar la boleta de pago interna.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 rounded">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed bg-white text-dark fw-medium rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            ¿Cuál es el horario para la entrega de resultados o validación administrativa?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary bg-white small pt-0">
                            La validación administrativa de boletas de pago y operaciones de oficina se efectúa rigurosamente en nuestro horario estándar de consulta externa: de lunes a viernes de 7:00 AM a 5:00 PM.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>
</body>
</html>