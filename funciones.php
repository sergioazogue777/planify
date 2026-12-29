<?php
date_default_timezone_set('Europe/Madrid');

// Solo pasamos nombres de fichero escritos por nosotros, nunca una ruta de la URL.
function leerJSON($nombre) {
    $ruta = __DIR__ . "/recursos/$nombre.json";
    if (!is_readable($ruta)) {
        throw new RuntimeException("No se puede abrir el fichero de $nombre.");
    }
    // Con true obtenemos un array y podemos recorrerlo con foreach.
    $datos = json_decode(file_get_contents($ruta), true);
    if (!is_array($datos)) {
        throw new RuntimeException("No se han podido leer los datos de $nombre.");
    }
    return $datos;
}

function guardarJSON($nombre, $datos) {
    // Guardamos la lista completa, incluidos los cambios del formulario.
    $ruta = __DIR__ . "/recursos/$nombre.json";
    if (!is_writable($ruta)) {
        throw new RuntimeException("No se puede escribir en $nombre.json.");
    }
    $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false || file_put_contents($ruta, $json) !== strlen($json)) {
        throw new RuntimeException("No se han podido guardar los datos de $nombre.");
    }
}

function nuevoId($lista) {
    // Buscamos el mayor ID para no repetirlo.
    $mayor = 0;
    foreach ($lista as $fila) {
        if ($fila['id'] > $mayor) $mayor = $fila['id'];
    }
    return $mayor + 1;
}

function buscarPorId($lista, $id) {
    foreach ($lista as $fila) {
        if ($fila['id'] === $id) return $fila;
    }
    return null;
}

function contarEntradasVendidas($id, $compras) {
    $total = 0;
    foreach ($compras as $compra) {
        if ($compra['actividadId'] === $id) $total += $compra['cantidad'];
    }
    return $total;
}

// El aforo se guarda una vez. Las plazas libres se recalculan en cada consulta.
function obtenerActividades() {
    $lista = leerJSON('actividades');
    $compras = leerJSON('compras');
    foreach ($lista as $i => $a) {
        $lista[$i]['disponibles'] = $a['aforo'] - contarEntradasVendidas($a['id'], $compras);
        $lista[$i]['pasada'] = $a['fecha'].' '.$a['hora'] <= date('Y-m-d H:i');
    }
    return $lista;
}

function texto($valor) {
    return is_string($valor) ? trim($valor) : '';
}

function obtenerCampo($nombre) {
    return texto($_POST[$nombre] ?? '');
}

// Escapamos los textos antes de ponerlos en el HTML.
function escaparHTML($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function euros($precio) {
    return number_format($precio, 2, ',', '.') . ' €';
}

function fecha($dia) {
    return date('d/m/Y', strtotime($dia));
}

function redirigir($pagina, $mensaje) {
    // Tras un POST redirigimos para que al recargar no se repita la compra o el alta.
    $_SESSION['aviso'] = $mensaje;
    header('Location: portal.php?action=' . $pagina, true, 303);
    exit;
}
