<?php
// Iniciar sesión de forma segura si no ha sido inicializada previamente
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center text-primary fw-bold" href="index.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-plus-lg me-2 text-primary border border-primary rounded p-1" viewBox="0 0 16 16" style="border-width: 2px !important;">
                <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/>
            </svg>
            SISTEMA HOSPITALARIO
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="nosotros.php">Sobre Nosotros</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="especialidades.php">Especialidades</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="farmacia.php">Farmacia</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="maternidad.php">Maternidad</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="contacto.php">Contacto</a></li>
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a class="btn btn-primary text-white rounded-pill px-4 shadow-sm fw-medium" href="cita.php">Solicitar Cita</a>
                </li>
                <?php if (isset($_SESSION['admin_logged'])): ?>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-outline-secondary rounded-pill px-3 fw-medium" href="../admin/dashboard.php">Panel Interno</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div style="margin-top: 85px;"></div>