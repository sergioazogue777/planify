<?php
require __DIR__ . '/../funciones.php';
header('Content-Type: application/json; charset=utf-8');

// Solo hay dos consultas públicas. Los usuarios y las compras son privados.
try {
    switch ($_GET['action'] ?? '') {
        case 'noticias':
            echo json_encode(leerJSON('noticias'));
            break;
        case 'actividades':
            echo json_encode(obtenerActividades());
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Consulta desconocida']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
