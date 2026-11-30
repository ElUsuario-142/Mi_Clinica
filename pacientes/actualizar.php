
<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../validaciones/paciente.php';
require_once __DIR__ . '/foto.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($conexion,
    "SELECT foto FROM paciente WHERE id_pac = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$paciente = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$paciente) {
    header('Location: index.php');
    exit;
}

$errores = validarPaciente($_POST, $conexion);

if (empty($errores)) {
    try {
        $foto = guardarFoto($_FILES['foto'] ?? null, $paciente['foto']);
    } catch (RuntimeException $e) {
        $errores[] = $e->getMessage();
    }
}

if (!empty($errores)) {
    require __DIR__ . '/../includes/header.php';

    foreach ($errores as $error) {
        echo '<p class="alert alert-danger">' . htmlspecialchars($error) . '</p>';
    }

    echo '<a href="editar.php?id=' . $id . '">Volver</a>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);
$idDiagno = (int) $_POST['id_diagno'];
$obraSocial = trim($_POST['obra_social']);

$sql = "UPDATE paciente SET nombre = ?, apellido = ?,
        id_diagno = ?, foto = ?, obra_social = ?
        WHERE id_pac = ?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "ssissi",
    $nombre, $apellido, $idDiagno, $foto, $obraSocial, $id);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php');
exit;
