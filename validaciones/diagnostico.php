
<?php

function validarDiagnostico($datos)
{
    $errores = [];
    $descripcion = trim($datos['descri_internacion'] ?? '');
    $diagnostico = trim($datos['diagnostico_principal'] ?? '');
    $costo = $datos['costo_adicional'] ?? '';
    if ($descripcion === '') {
        $errores[] = "La descripción es obligatoria.";
    }
    if ($diagnostico === '' || strlen($diagnostico) > 100) {
        $errores[] = "El diagnóstico debe tener entre 1 y 100 caracteres.";
    }
    if (!is_numeric($costo) || $costo < 0) {
        $errores[] = "El costo debe ser un número mayor o igual a cero.";
    }
    return $errores;
}
