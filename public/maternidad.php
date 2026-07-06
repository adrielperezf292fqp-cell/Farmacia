<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maternidad Preferencial - Sistema Hospitalario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php include '../components/navbar.php'; ?>

    <section class="bg-light py-5 mb-5 border-bottom">
        <div class="container text-center py-4 fade-in-element">
            <h1 class="display-5 fw-bold text-dark">Programa de Maternidad Preferencial</h1>
            <p class="lead text-secondary max-width-600 mx-auto">Un espacio dedicado a brindar orientación experta, rigurosa y humana a las futuras madres.</p>
        </div>
    </section>

    <main class="container py-3">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <h2 class="fw-bold text-dark mb-3">Control Prenatal Integral</h2>
                <p class="text-secondary">El seguimiento continuo por parte de un especialista reduce drásticamente las complicaciones gestacionales. Recomendamos estructurar sus visitas mensuales de control para monitorear el correcto desarrollo del bebé y los indicadores biológicos de la madre (presión arterial, glucosa y nutrición avanzada).</p>
                <div class="p-3 bg-white rounded shadow-sm border-start border-primary border-4 mb-3">
                    <h6 class="fw-bold mb-1">💡 Consejo del Mes: Nutrición</h6>
                    <p class="text-secondary small mb-0">Priorice alimentos ricos en ácido fólico, hierro y calcio. Mantenerse adecuadamente hidratada mejora la circulación placentaria.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=800&q=80" alt="Cuidado de Maternidad" class="img-fluid rounded shadow-sm">
            </div>
        </div>

        <!-- Módulo de Vacunas Críticas Obligatorias -->
        <div class="my-5">
            <h3 class="fw-bold text-dark text-center mb-4">Esquema de Vacunación en el Embarazo</h3>
            <p class="text-secondary text-center max-width-600 mx-auto mb-4">Inmunizar a la madre transfiere anticuerpos esenciales al recién nacido antes de sus primeras dosis independientes.</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="bg-white p-4 rounded shadow-sm h-100 border-bottom border-primary border-3">
                        <div class="fs-2 mb-2">💉</div>
                        <h6 class="fw-bold text-dark">Tdap (Tos Ferina, Difteria y Tétanos)</h6>
                        <p class="text-secondary small mb-0">Administrada rigurosamente entre las semanas 27 y 36 de cada gestación para brindar inmunidad temprana al bebé contra la tos ferina.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white p-4 rounded shadow-sm h-100 border-bottom border-primary border-3">
                        <div class="fs-2 mb-2">🦠</div>
                        <h6 class="fw-bold text-dark">Influenza (Estacional)</h6>
                        <p class="text-secondary small mb-0">Segura en cualquier trimestre del embarazo. Previene complicaciones respiratorias agudas tanto en la madre como en el lactante.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white p-4 rounded shadow-sm h-100 border-bottom border-primary border-3">
                        <div class="fs-2 mb-2">🧬</div>
                        <h6 class="fw-bold text-dark">Hepatitis B</h6>
                        <p class="text-secondary small mb-0">Recomendada bajo indicación médica en madres con factores de riesgo para evitar la transmisión vertical durante el parto.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>
</body>
</html>