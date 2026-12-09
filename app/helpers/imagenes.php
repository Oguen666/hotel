<?php

define('DIR_SUBIDAS', __DIR__ . '/../../public/images/uploads/');

// mime y extensiones =================================
function subirImagen($archivo) {
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    if ($archivo['size'] > 5 * 1024 * 1024) {
        return false;
    }

    $mimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif'
];

    $mime_tipo = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $archivo['tmp_name']);
    if (!isset($mimes[$mime_tipo])) {
        return false;
    }

    // cifrado con md5 y calculo del nombre ==================================================
    $clave  = 'espaniacampeoooon';
    $nombre = md5($clave . $archivo['name'] . uniqid()) . '.' . $mimes[$mime_tipo];

    if (move_uploaded_file($archivo['tmp_name'], DIR_SUBIDAS . $nombre)) {
        return '/images/uploads/' . $nombre;
    }

    return false;
}

// borra una imagen del directorio =============================================
function borrarImagen($ruta) {
    $archivo = DIR_SUBIDAS . basename($ruta);
    if ($ruta && file_exists($archivo)) {
        unlink($archivo);
    }
}