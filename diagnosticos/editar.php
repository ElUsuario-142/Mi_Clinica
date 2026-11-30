
<?php
require_once __DIR__ . '/../config/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}
$sql = "SELECT * FROM diagnostico WHERE id_diagno = ?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$diagnostico = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$diagnostico) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="titulo-principal mb-4">Editar diagnóstico</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="actualizar.php" method="POST">
            <input type="hidden" name="id"
                value="<?= $diagnostico['id_diagno'] ?>">

            <?php require __DIR__ . '/formulario.php'; ?>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
