
<?php

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../validaciones/paciente.php';
require_once __DIR__ . '/foto.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$errores = validarPaciente($_POST, $conexion);

if (empty($errores)) {
    try {
        $foto = guardarFoto($_FILES['foto'] ?? null);
    } catch (RuntimeException $e) {
        $errores[] = $e->getMessage();
    }
}

if (!empty($errores)) {
    require __DIR__ . '/../includes/header.php';

    foreach ($errores as $error) {
        echo '<p class="alert alert-danger">' . htmlspecialchars($error) . '</p>';
    }

    echo '<a href="crear.php" class="btn btn-secondary">Volver</a>';

    require __DIR__ . '/../includes/footer.php';
    exit;
}

$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);
$idDiagno = (int) $_POST['id_diagno'];
$obraSocial = trim($_POST['obra_social']);

$sql = "INSERT INTO paciente
        (nombre, apellido, id_diagno, foto, obra_social)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "ssiss",
    $nombre, $apellido, $idDiagno, $foto, $obraSocial);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php');
exit;
