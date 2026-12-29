<?php
// Este archivo solo se ejecuta tras comprobar los permisos en portal.php.
if (!isset($pagina)) exit;

if (campo('salir') === 'si') {
    session_destroy();
    header('Location: portal.php');
    exit;
}

// El login comprueba el correo y la clave de la misma cuenta.
if ($pagina === 'login') {
    $usuarios = leer('usuarios');
    $email = strtolower(campo('email'));
    $clave = $_POST['clave'] ?? '';

    foreach ($usuarios as $usuario) {
        if ($usuario['email'] === $email && is_string($clave) && password_verify($clave, $usuario['passwordHash'])) {
            session_regenerate_id(true);
            $_SESSION['usuarioId'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            ir('home', 'Hola, '.$usuario['nombre'].'.');
        }
    }
    $error = 'El correo o la contraseña no coinciden.';
}

// El registro siempre crea un usuario normal.
if ($pagina === 'registro') {
    $usuarios = leer('usuarios');
    $email = strtolower(campo('email'));
    $clave = $_POST['clave'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Revisa el correo.');
    }
    if (campo('nombre') === '' || !is_string($clave) || strlen($clave) < 6 || strlen($clave) > 72) {
        throw new Exception('Escribe tu nombre y una clave de al menos 6 caracteres, con un máximo de 72 bytes.');
    }
    foreach ($usuarios as $usuario) {
        if ($usuario['email'] === $email) {
            throw new Exception('Este correo ya está registrado.');
        }
    }
    $usuarios[] = [
        'id' => nuevoId($usuarios), 'nombre' => campo('nombre'), 'email' => $email,
        'passwordHash' => password_hash($clave, PASSWORD_DEFAULT),
        'rol' => 'usuario', 'suscrito' => isset($_POST['suscrito'])
    ];
    guardar('usuarios', $usuarios);
    ir('login', 'Cuenta creada. Ya puedes entrar.');
}

if ($pagina === 'personalizar') {
    $usuarios = leer('usuarios');
    foreach ($usuarios as $i => $u) {
        if ($u['id'] === $_SESSION['usuarioId']) {
            $usuarios[$i]['suscrito'] = isset($_POST['suscrito']);
        }
    }
    guardar('usuarios', $usuarios);
    ir('personalizar', 'Suscripción actualizada. No se envían correos reales.');
}

// El administrador da de alta la actividad. El identificador lo asigna PHP.
if ($pagina === 'formularioActividad') {
    foreach (['titulo', 'descripcion', 'municipio', 'lugar'] as $dato) {
        if (campo($dato) === '') throw new Exception('Falta el campo '.$dato.'.');
    }
    $momento = campo('fecha').' '.campo('hora');
    $inicio = strtotime($momento);
    if (!$inicio || date('Y-m-d H:i', $inicio) !== $momento || $inicio <= time()) {
        throw new Exception('Elige una fecha y una hora futuras.');
    }
    $aforo = filter_var(campo('aforo'), FILTER_VALIDATE_INT);
    $precio = campo('precio');
    if ($aforo === false || $aforo < 0 || !is_numeric($precio) || $precio < 0 || $precio > 99999.99) {
        throw new Exception('Revisa el aforo y el precio. No pueden ser negativos.');
    }
    if (!in_array(campo('cartel'), $carteles)) throw new Exception('Elige un cartel de la lista.');

    $lista = leer('actividades');
    $lista[] = [
        'id' => nuevoId($lista), 'titulo' => campo('titulo'), 'descripcion' => campo('descripcion'),
        'fecha' => campo('fecha'), 'hora' => campo('hora'),
        'municipio' => campo('municipio'), 'lugar' => campo('lugar'),
        'precio' => round($precio, 2), 'aforo' => $aforo,
        'imagen' => 'imagenes/actividades/'.campo('cartel').'.jpg'
    ];
    guardar('actividades', $lista);
    ir('gestionarActividades', 'Actividad guardada.');
}

if ($pagina === 'comprar') {
    // Volvemos a comprobar las plazas y el precio aunque ya aparezcan en pantalla.
    $cantidad = filter_var(campo('cantidad'), FILTER_VALIDATE_INT);
    if ($actividad['pasada']) throw new Exception('Actividad no disponible.');
    if ($cantidad === false || $cantidad < 1 || $cantidad > $actividad['disponibles']) {
        throw new Exception('Cantidad incorrecta. Quedan '.$actividad['disponibles'].' entradas.');
    }
    $compras = leer('compras');
    $compras[] = [
        'id' => nuevoId($compras), 'usuarioId' => $_SESSION['usuarioId'], 'actividadId' => $id,
        'cantidad' => $cantidad, 'precioUnitario' => $actividad['precio'], 'fechaCompra' => date('Y-m-d H:i')
    ];
    guardar('compras', $compras);
    ir('misEntradas', 'Compra simulada confirmada. Total: '.euros($cantidad * $actividad['precio']));
}
