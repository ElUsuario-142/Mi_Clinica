
<?php

function validarPaciente($datos, $conexion)
{
    $errores = [];

    $nombre = $datos['nombre'] ?? '';
    $apellido = $datos['apellido'] ?? '';
    $obraSocial = $datos['obra_social'] ?? '';

    $idDiagno = filter_var(
        $datos['id_diagno'] ?? '',
        FILTER_VALIDATE_INT
    );

     $patron = "/\A\p{L}[\p{L} '-]{0,49}\z/u";

    if (!is_string($nombre) ||
        !preg_match($patron, trim($nombre))) {
        $errores[] = "El nombre ingresado no es válido.";
    }

    if (!is_string($apellido) ||
        !preg_match($patron, trim($apellido))) {
        $errores[] = "El apellido ingresado no es válido.";
    }

    if (!is_string($obraSocial) ||
        !mb_check_encoding($obraSocial, 'UTF-8') ||
        trim($obraSocial) === '' ||
        mb_strlen(trim($obraSocial)) > 100) {
        $errores[] = "La obra social no es válida.";
    }

    if (!$idDiagno || $idDiagno < 1 || $idDiagno > 2147483647) {
        $errores[] = "Debe seleccionar un diagnóstico válido.";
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
