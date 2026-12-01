<?php

function validarConsulta($datos, $conexion)
{
    $errores = [];

    $idPac = filter_var(
        $datos['id_pac'] ?? '',
        FILTER_VALIDATE_INT
    );

    $monto = $datos['monto_total'] ?? '';
    $urgencia = $datos['nivel_urgencia'] ?? '';

    if (!is_numeric($monto) ||
        !is_finite((float) $monto) ||
        $monto < 0 || $monto > 3.4e38) {
        $errores[] = "El monto total ingresado no es válido.";
    }

    if (!in_array($urgencia, ['baja', 'media', 'alta'], true)) {
        $errores[] = "El nivel de urgencia no es válido.";
    }

    if (!$idPac || $idPac < 1 || $idPac > 2147483647) {
        $errores[] = "Debe seleccionar un paciente válido.";
    } else {
        $sql = "SELECT p.id_pac
        FROM paciente p
        INNER JOIN diagnostico d
        ON p.id_diagno = d.id_diagno
        WHERE p.id_pac = ?";

        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idPac);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) === 0) {
            $errores[] = "El paciente seleccionado no tiene un diagnóstico válido.";
        }

        mysqli_stmt_close($stmt);
    }
    return $errores;
}