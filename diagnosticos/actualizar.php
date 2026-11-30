
<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../validaciones/diagnostico.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$errores = validarDiagnostico($_POST);

if (!empty($errores)) {
    require __DIR__ . '/../includes/header.php';

    foreach ($errores as $error) {
        echo '<p class="alert alert-danger">' . htmlspecialchars($error) . '</p>';
    }

    echo '<a href="editar.php?id=' . $id . '">Volver</a>';

    require __DIR__ . '/../includes/footer.php';
    exit;
}

$descripcion = trim($_POST['descri_internacion']);
$diagnostico = trim($_POST['diagnostico_principal']);
$costo = (float) $_POST['costo_adicional'];

$sql = "UPDATE diagnostico
        SET descri_internacion = ?,
            diagnostico_principal = ?,
            costo_adicional = ?
        WHERE id_diagno = ?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "ssdi",
    $descripcion, $diagnostico, $costo, $id);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php');
exit;
