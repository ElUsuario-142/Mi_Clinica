<?php
require_once __DIR__ . '/../config/conexion.php';

$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = filter_input($esPost ? INPUT_POST : INPUT_GET,
    'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

if ($esPost) {
    $sql = "DELETE FROM consulta WHERE id_consulta = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($conexion,
    "SELECT id_consulta FROM consulta WHERE id_consulta = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$consulta = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$consulta) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="titulo-principal">Eliminar consulta</h1>

<div class="alert alert-warning">
    ¿Está seguro de eliminar la consulta número <?= $id ?>?
</div>

<form method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">
    <button type="submit" class="btn btn-danger">Confirmar eliminación</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>