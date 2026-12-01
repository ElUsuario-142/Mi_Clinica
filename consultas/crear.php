<?php
require_once __DIR__ . '/../config/conexion.php';

$sql = "SELECT p.id_pac, p.nombre, p.apellido,
        d.diagnostico_principal
        FROM paciente p
        INNER JOIN diagnostico d ON p.id_diagno = d.id_diagno
        ORDER BY p.apellido ASC";

$pacientes = mysqli_query($conexion, $sql);

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="titulo-principal mb-4">Nueva consulta</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <?php if (mysqli_num_rows($pacientes) === 0): ?>

            <div class="alert alert-warning">
                Primero debe registrar un paciente.
            </div>

            <a href="/pacientes/crear.php" class="btn btn-clinica">
                Crear paciente
            </a>

        <?php else: ?>

            <form action="guardar.php" method="POST">

                <?php require __DIR__ . '/formulario.php'; ?>

            </form>

        <?php endif; ?>

    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>