<?php
require_once __DIR__ . '/../config/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$sql = "SELECT * FROM consulta WHERE id_consulta = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$consulta = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

mysqli_stmt_close($stmt);

if (!$consulta) {
    header('Location: index.php');
    exit;
}

$sql = "SELECT p.id_pac, p.nombre, p.apellido,
        d.diagnostico_principal
        FROM paciente p
        INNER JOIN diagnostico d ON p.id_diagno = d.id_diagno
        ORDER BY p.apellido ASC";

$pacientes = mysqli_query($conexion, $sql);

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="titulo-principal mb-4">Editar consulta</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="actualizar.php" method="POST">

            <input type="hidden" name="id"
                value="<?= $consulta['id_consulta'] ?>">

            <?php require __DIR__ . '/formulario.php'; ?>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>