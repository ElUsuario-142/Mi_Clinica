
<?php

function validarPaciente($datos, $conexion)
{
    $errores = [];

    $nombre = trim($datos['nombre'] ?? '');
    $apellido = trim($datos['apellido'] ?? '');
    $obraSocial = trim($datos['obra_social'] ?? '');

    $idDiagno = filter_var(
        $datos['id_diagno'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (!preg_match('/^[\p{L}\s\'-]{1,50}$/u', $nombre)) {
        $errores[] = "El nombre ingresado no es válido.";
    }

    if (!preg_match('/^[\p{L}\s\'-]{1,50}$/u', $apellido)) {
        $errores[] = "El apellido ingresado no es válido.";
    }

    if ($obraSocial === '' || mb_strlen($obraSocial) > 100) {
        $errores[] = "La obra social no es válida.";
    }

    if (!$idDiagno || $idDiagno < 1) {
        $errores[] = "Debe seleccionar un diagnóstico.";
    } else {
        $sql = "SELECT id_diagno FROM diagnostico WHERE id_diagno = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idDiagno);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($resultado) === 0) {
            $errores[] = "El diagnóstico seleccionado no existe.";
        }
        mysqli_stmt_close($stmt);
    }
    return $errores;
}
