
<?php
require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$sql = "SELECT id_consulta FROM consulta
        WHERE id_pac = ? LIMIT 1";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$tieneConsultas = mysqli_num_rows($resultado) > 0;

mysqli_stmt_close($stmt);

if ($tieneConsultas) {
    require __DIR__ . '/../includes/header.php';
    ?>

    <div class="alert alert-danger">
        No se puede eliminar un paciente con consultas asociadas.
    </div>

    <a href="index.php" class="btn btn-secondary">Volver</a>

    <?php
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$sql = "DELETE FROM paciente WHERE id_pac = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php');
exit;
