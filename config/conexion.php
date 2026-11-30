
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "mi_clinica";

try {
    $conexion = mysqli_connect(
        $servidor,
        $usuario,
        $contrasena,
        $base_datos
    );

    mysqli_set_charset($conexion, "utf8mb4");

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    die("Error al conectar con la base de datos.");
}
