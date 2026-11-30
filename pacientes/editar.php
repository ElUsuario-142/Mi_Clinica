
<?php
require_once __DIR__ . '/../config/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$sql = "SELECT * FROM paciente WHERE id_pac = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$paciente = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$paciente) {
    header('Location: index.php');
    exit;
}

$diagnosticos = mysqli_query(
    $conexion,
    "SELECT * FROM diagnostico ORDER BY diagnostico_principal"
);

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="titulo-principal mb-4">Editar paciente</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="actualizar.php" method="POST"
            enctype="multipart/form-data">

            <input type="hidden" name="id"
                value="<?= $paciente['id_pac'] ?>">

            <?php if ($paciente['foto'] !== 'sin_foto.png'): ?>
                <img src="/assets/img/<?= rawurlencode($paciente['foto']) ?>"
                    width="100" height="100" alt="Foto actual"
                    class="rounded-circle object-fit-cover mb-3">
            <?php endif; ?>

            <?php require __DIR__ . '/formulario.php'; ?>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
