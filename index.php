
<?php
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="mb-4">
    <h1 class="titulo-principal">Panel de administración</h1>
    <p class="text-secondary">
        Bienvenido al sistema de gestión clínica.
    </p>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-modulo shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-people icono-modulo"></i>
                <h3 class="mt-3">Pacientes</h3>
                <p class="text-secondary">
                    Administrar los pacientes de la clínica.
                </p>
                <a href="/pacientes/index.php" class="btn btn-clinica">
                    Gestionar pacientes
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-modulo shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-clipboard2-pulse icono-modulo"></i>
                <h3 class="mt-3">Diagnósticos</h3>
                <p class="text-secondary">
                    Administrar los diagnósticos disponibles.
                </p>
                <a href="/diagnosticos/index.php" class="btn btn-clinica">
                    Gestionar diagnósticos
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-modulo shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-journal-medical icono-modulo"></i>
                <h3 class="mt-3">Consultas</h3>
                <p class="text-secondary">
                    Administrar las consultas médicas.
                </p>
                <a href="/consultas/index.php" class="btn btn-clinica">
                    Gestionar consultas
                </a>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
