<?php
// Solo el portal, la API y los recursos visuales deben abrirse desde el navegador.
$ruta = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$carpetas = ['/css', '/js', '/imagenes', '/imagenes/actividades'];
$esRecurso = in_array(dirname($ruta), $carpetas)
    && in_array(pathinfo($ruta, PATHINFO_EXTENSION), ['css', 'js', 'png', 'jpg']);

if ($ruta === '/') {
    header('Location: portal.php');
} elseif ($ruta === '/portal.php' || $ruta === '/apiPortal.php' || $esRecurso) {
    return false; // El servidor integrado de PHP se encarga de servir este archivo.
} else {
    http_response_code(404);
    echo 'Recurso no disponible';
}
