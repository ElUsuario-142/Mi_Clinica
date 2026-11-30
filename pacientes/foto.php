
<?php

function guardarFoto($archivo, $fotoActual = 'sin_foto.png')
{
    if (!$archivo || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return $fotoActual;
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Error al cargar la fotografía.");
    }

    if ($archivo['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException("La fotografía supera los 2 MB.");
    }

    $permitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $mime = mime_content_type($archivo['tmp_name']);

    if (!isset($permitidos[$mime])) {
        throw new RuntimeException("Formato de imagen no permitido.");
    }

    $nombre = bin2hex(random_bytes(16)) . '.' . $permitidos[$mime];
    $destino = __DIR__ . '/../assets/img/' . $nombre;

    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        throw new RuntimeException("No se pudo guardar la fotografía.");
    }

    return $nombre;
}
