<?php

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../validaciones/consulta.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$errores = validarConsulta($_POST, $conexion);

if (!empty($errores)) {
    require __DIR__ . '/../includes/header.php';

    foreach ($errores as $error) {
        echo '<p class="alert alert-danger">'.htmlspecialchars($error).'</p>';
    }

    echo '<a href="crear.php" class="btn btn-secondary">Volver</a>';

    require __DIR__ . '/../includes/footer.php';
    exit;
}

$idPac = (int) $_POST['id_pac'];
$monto = (float) $_POST['monto_total'];
$urgencia = $_POST['nivel_urgencia'];

$sql = "INSERT INTO consulta
        (id_pac, monto_total, nivel_urgencia)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "ids",
    $idPac, $monto, $urgencia);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php');
exit;