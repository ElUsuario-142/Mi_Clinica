<?php

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../validaciones/consulta.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$errores = validarConsulta($_POST, $conexion);

if (!empty($errores)) {
    require __DIR__ . '/../includes/header.php';

    foreach ($errores as $error) {
        echo '<p class="alert alert-danger">'.htmlspecialchars($error).'</p>';
    }

    echo '<a href="editar.php?id='.$id.'">Volver</a>';

    require __DIR__ . '/../includes/footer.php';
    exit;
}

$idPac = (int) $_POST['id_pac'];
$monto = (float) $_POST['monto_total'];
$urgencia = $_POST['nivel_urgencia'];

$sql = "UPDATE consulta
        SET id_pac = ?,
            monto_total = ?,
            nivel_urgencia = ?
        WHERE id_consulta = ?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "idsi",
    $idPac, $monto, $urgencia, $id);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php');
exit;