
<?php
require_once __DIR__ . '/../config/conexion.php';

$diagnosticos = mysqli_query(
    $conexion,
    "SELECT * FROM diagnostico ORDER BY diagnostico_principal"
);

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="titulo-principal mb-4">Nuevo paciente</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <?php if (mysqli_num_rows($diagnosticos) === 0): ?>
            <div class="alert alert-warning">
                Primero debe registrar un diagnóstico.
            </div>
            <a href="/diagnosticos/crear.php" class="btn btn-clinica">
                Crear diagnóstico
            </a>
        <?php else: ?>

            <form action="guardar.php" method="POST"
                enctype="multipart/form-data">

                <?php require __DIR__ . '/formulario.php'; ?>

            </form>

        <?php endif; ?>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
