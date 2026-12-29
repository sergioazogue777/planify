<?php
date_default_timezone_set('Europe/Madrid');

// Solo pasamos nombres de fichero escritos por nosotros, nunca una ruta de la URL.
function leer($nombre) {
    $texto = @file_get_contents(__DIR__ . "/recursos/$nombre.json");
    $datos = json_decode($texto, true);
    if (!is_array($datos)) {
        throw new RuntimeException("No se han podido leer los datos de $nombre.");
    }
    return $datos;
}

function guardar($nombre, $datos) {
    // Preparamos el fichero completo antes de sustituir el original.
    $ruta = __DIR__ . "/recursos/$nombre.json";
    $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false || @file_put_contents("$ruta.tmp", $json) !== strlen($json)
        || !@rename("$ruta.tmp", $ruta)) {
        throw new RuntimeException('No se pudo guardar. Revisa los permisos de la carpeta recursos.');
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

function buscar($lista, $id) {
    foreach ($lista as $fila) {
        if ($fila['id'] === $id) return $fila;
    }
    return null;
}

function vendidas($id, $compras) {
    $total = 0;
    foreach ($compras as $compra) {
        if ($compra['actividadId'] === $id) $total += $compra['cantidad'];
    }
    return $total;
}

// El aforo se guarda una vez. Las plazas libres se recalculan en cada consulta.
function catalogo() {
    $lista = leer('actividades');
    $compras = leer('compras');
    foreach ($lista as $i => $a) {
        $lista[$i]['disponibles'] = $a['aforo'] - vendidas($a['id'], $compras);
        $lista[$i]['pasada'] = $a['fecha'].' '.$a['hora'] <= date('Y-m-d H:i');
    }
    return $lista;
}

function texto($valor) {
    return is_string($valor) ? trim($valor) : '';
}

function campo($nombre) {
    return texto($_POST[$nombre] ?? '');
}

// Escapamos los textos antes de ponerlos en el HTML.
function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function euros($precio) {
    return number_format($precio, 2, ',', '.') . ' €';
}

function fecha($dia) {
    return date('d/m/Y', strtotime($dia));
}

function ir($pagina, $mensaje) {
    $_SESSION['aviso'] = $mensaje;
    header('Location: portal.php?action=' . $pagina, true, 303);
    exit;
}

function token() {
    echo '<input type="hidden" name="token" value="' . h($_SESSION['token']) . '">';
}
