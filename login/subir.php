<?php
$carpetaDestino = '../imagenes/productos/';
$tiposPermitidos = [ 'image/png', 'image/gif'];

// Lista de campos esperados
$campos = ['imagenInicio', 'imagenPresentacion', 'gif', 'imagenFondo'];

foreach ($campos as $campo) {
    if (isset($_FILES[$campo]) && $_FILES[$campo]['error'] === UPLOAD_ERR_OK) {
        $nombreArchivo = basename($_FILES[$campo]['name']);
        $tipoArchivo = $_FILES[$campo]['type'];
        $rutaTemporal = $_FILES[$campo]['tmp_name'];
        $rutaDestino = rtrim($carpetaDestino, '/') . '/' . $nombreArchivo;

        // Validar tipo de archivo
        if (!in_array($tipoArchivo, $tiposPermitidos)) {
            echo "Tipo no permitido para $campo: $nombreArchivo<br>";
            continue;
        }

        // Mover archivo y reemplazar si existe
        if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
            echo "Archivo $campo subido: $nombreArchivo<br>";
        } else {
            echo "Error al subir $campo<br>";
        }
    } else {
        echo "No se recibió archivo en $campo o hubo un error.<br>";
    }
}
?>
