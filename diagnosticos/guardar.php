
<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../validaciones/diagnostico.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$errores = validarDiagnostico($_POST);

if (!empty($errores)) {
    require __DIR__ . '/../includes/header.php';

    foreach ($errores as $error) {
        echo '<p class="alert alert-danger">' . htmlspecialchars($error) . '</p>';
    }
    echo '<a href="crear.php" class="btn btn-secondary">Volver</a>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}
$descripcion = trim($_POST['descri_internacion']);
$diagnostico = trim($_POST['diagnostico_principal']);
$costo = (float) $_POST['costo_adicional'];
$sql = "INSERT INTO diagnostico
        (descri_internacion, diagnostico_principal, costo_adicional)
        VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "ssd",
    $descripcion, $diagnostico, $costo);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
header('Location: index.php');
exit;
