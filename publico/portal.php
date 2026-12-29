<?php
require __DIR__ . '/../funciones.php';
// Compartimos la sesión entre las páginas del portal.
session_start();
$rol = $_SESSION['rol'] ?? 'visitante';
$pagina = texto($_GET['action'] ?? 'home');
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
$error = '';

// Esta lista limita los archivos que podemos incluir desde la URL.
$titulos = [
    'home' => 'Inicio', 'actividades' => 'Actividades', 'detalleActividad' => 'Detalle',
    'registro' => 'Crear cuenta', 'login' => 'Iniciar sesión', 'juego' => '¿Dónde está la entrada?',
    'comprar' => 'Comprar entradas', 'misEntradas' => 'Mis entradas',
    'gestionarActividades' => 'Gestionar actividades', 'formularioActividad' => 'Nueva actividad',
    'listarUsuarios' => 'Usuarios', 'personalizar' => 'Preferencias',
    'quienesSomos' => 'Quiénes somos', 'politicaLegal' => 'Aviso legal', 'cookies' => 'Cookies'
];
// Comprobamos el rol aunque alguien escriba la dirección a mano.
$privadas = [
    'gestionarActividades' => 'admin', 'formularioActividad' => 'admin', 'listarUsuarios' => 'admin',
    'comprar' => 'usuario', 'misEntradas' => 'usuario', 'registro' => 'visitante', 'login' => 'visitante'
];

$carteles = ['jazz', 'teatro', 'ceramica', 'cine', 'fotografia', 'musica'];
if (!isset($titulos[$pagina])) {
    http_response_code(404);
    $error = 'Esta página no existe.';
    $pagina = 'error';
} elseif ((isset($privadas[$pagina]) && $rol !== $privadas[$pagina])
    || ($pagina === 'personalizar' && $rol === 'visitante')) {
    http_response_code(403);
    $error = 'Tu cuenta no tiene acceso a esta página.';
    $pagina = 'error';
}

try {
    if ($pagina === 'comprar' || $pagina === 'detalleActividad') {
        $actividad = buscarPorId(obtenerActividades(), $id);
        if (!$actividad) {
            http_response_code(404);
            $pagina = 'error';
            $error = 'No hemos encontrado esa actividad.';
        }
    }

    if ($pagina !== 'error' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require __DIR__ . '/../acciones.php';
    }
} catch (Exception $e) {
    $error = $e->getMessage();
    if (($pagina === 'comprar' || $pagina === 'detalleActividad') && !isset($actividad)) {
        $pagina = 'error';
    }
}

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/menu.php';
?>
<div class="contenedor columnas">
    <main id="contenido">
        <?php if ($aviso): ?><p role="status" class="aviso"><?= escaparHTML($aviso) ?></p><?php endif ?>
        <?php if ($error): ?><p role="alert" class="error"><?= escaparHTML($error) ?></p><?php endif ?>
        <?php if ($pagina === 'error'): ?>
            <h1>Página no disponible</h1>
            <a href="portal.php">Volver a la portada</a>
        <?php else:
            try {
                require __DIR__ . "/../paginas/$pagina.php";
            } catch (RuntimeException $e) {
                echo '<p role="alert" class="error">'.escaparHTML($e->getMessage()).'</p>';
            }
        endif ?>
    </main>
    <?php require __DIR__ . '/../partials/aside.php' ?>
</div>
<?php require __DIR__ . '/../partials/footer.php' ?>
