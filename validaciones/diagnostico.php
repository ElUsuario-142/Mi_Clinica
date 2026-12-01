
<?php

function validarDiagnostico($datos)
{
    $errores = [];
    $descripcion = $datos['descri_internacion'] ?? '';
    $diagnostico = $datos['diagnostico_principal'] ?? '';
    $costo = $datos['costo_adicional'] ?? '';
    
    //fix de las validaciones xd
    if (!is_string($descripcion) ||
        !mb_check_encoding($descripcion, 'UTF-8') ||
        trim($descripcion) === '' ||
        strlen(trim($descripcion)) > 65535) {
        $errores[] = "La descripción de internación no es válida.";
    }

    if (!is_string($diagnostico) ||
        !mb_check_encoding($diagnostico, 'UTF-8') ||
        trim($diagnostico) === '' ||
        mb_strlen(trim($diagnostico)) > 100) {
        $errores[] = "El diagnóstico debe tener entre 1 y 100 caracteres.";
    }

    if (!is_numeric($costo) ||
        !is_finite((float) $costo) ||
        $costo < 0 || $costo > 3.4e38) {
        $errores[] = "El costo adicional no es válido.";
    }
    return $errores;
}
