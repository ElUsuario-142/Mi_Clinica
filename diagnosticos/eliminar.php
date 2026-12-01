<?php
require_once __DIR__ . '/../config/conexion.php';

$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = filter_input($esPost ? INPUT_POST : INPUT_GET,
    'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1 || $id > 2147483647) {
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($conexion,
    "SELECT id_diagno FROM diagnostico WHERE id_diagno = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$diagnostico = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$diagnostico) {
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($conexion,
    "SELECT id_pac FROM paciente WHERE id_diagno = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$asociado = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
mysqli_stmt_close($stmt);

if ($esPost && !$asociado) {
    $stmt = mysqli_prepare($conexion,
        "DELETE FROM diagnostico WHERE id_diagno = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="titulo-principal">Eliminar diagnóstico</h1>

<?php if ($asociado): ?>
    <div class="alert alert-danger">
        No se puede eliminar el diagnóstico porque tiene pacientes asociados.
    </div>
    <a href="index.php" class="btn btn-secondary">Volver</a>
<?php else: ?>
    <div class="alert alert-warning">
        ¿Está seguro de eliminar el diagnóstico número <?= $id ?>?
    </div>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit" class="btn btn-danger">Confirmar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>