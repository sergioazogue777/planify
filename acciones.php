<?php
// Este archivo solo se ejecuta tras comprobar los permisos en portal.php.
if (!isset($pagina)) exit;

if (obtenerCampo('salir') === 'si') {
    session_destroy();
    header('Location: portal.php');
    exit;
}

// El login comprueba el correo y la clave de la misma cuenta.
if ($pagina === 'login') {
    $usuarios = leerJSON('usuarios');
    $email = strtolower(obtenerCampo('email'));
    $clave = $_POST['clave'] ?? '';

    foreach ($usuarios as $usuario) {
        if ($usuario['email'] === $email && is_string($clave) && password_verify($clave, $usuario['passwordHash'])) {
            // Al entrar renovamos la sesión y copiamos el rol de la cuenta.
            session_regenerate_id(true);
            $_SESSION['usuarioId'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            redirigir('home', 'Hola, '.$usuario['nombre'].'.');
        }
    }
    $error = 'El correo o la contraseña no coinciden.';
}

// El registro siempre crea un usuario normal.
if ($pagina === 'registro') {
    $usuarios = leerJSON('usuarios');
    $email = strtolower(obtenerCampo('email'));
    $clave = $_POST['clave'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Revisa el correo.');
    }
    if (obtenerCampo('nombre') === '') {
        throw new Exception('Escribe tu nombre.');
    }
    // La u permite contar una letra con tilde como un solo carácter.
    if (!is_string($clave) || !preg_match('/.{7}/u', $clave) || !preg_match('/[0-9]/', $clave)) {
        throw new Exception('La contraseña debe tener al menos 7 caracteres y un número.');
    }
    if (strlen($clave) > 72) {
        throw new Exception('La contraseña supera el máximo de 72 bytes.');
    }
    foreach ($usuarios as $usuario) {
        if ($usuario['email'] === $email) {
            throw new Exception('Este correo ya está registrado.');
        }
    }
    $usuarios[] = [
        'id' => nuevoId($usuarios), 'nombre' => obtenerCampo('nombre'), 'email' => $email,
        'passwordHash' => password_hash($clave, PASSWORD_DEFAULT),
        'rol' => 'usuario', 'suscrito' => isset($_POST['suscrito'])
    ];
    guardarJSON('usuarios', $usuarios);
    redirigir('login', 'Cuenta creada. Ya puedes entrar.');
}

if ($pagina === 'personalizar') {
    $usuarios = leerJSON('usuarios');
    foreach ($usuarios as $i => $u) {
        if ($u['id'] === $_SESSION['usuarioId']) {
            $usuarios[$i]['suscrito'] = isset($_POST['suscrito']);
        }
    }
    guardarJSON('usuarios', $usuarios);
    redirigir('personalizar', 'Suscripción actualizada. No se envían correos reales.');
}

// El administrador da de alta la actividad. El identificador lo asigna PHP.
if ($pagina === 'formularioActividad') {
    foreach (['titulo', 'descripcion', 'municipio', 'lugar'] as $dato) {
        if (obtenerCampo($dato) === '') throw new Exception('Falta el campo '.$dato.'.');
    }
    $momento = obtenerCampo('fecha').' '.obtenerCampo('hora');
    $inicio = strtotime($momento);
    if (!$inicio || date('Y-m-d H:i', $inicio) !== $momento || $inicio <= time()) {
        throw new Exception('Elige una fecha y una hora futuras.');
    }
    $aforo = filter_var(obtenerCampo('aforo'), FILTER_VALIDATE_INT);
    $precio = obtenerCampo('precio');
    if ($aforo === false || $aforo < 0 || !is_numeric($precio) || $precio < 0 || $precio > 99999.99) {
        throw new Exception('Revisa el aforo y el precio. No pueden ser negativos.');
    }
    if (!in_array(obtenerCampo('cartel'), $carteles)) throw new Exception('Elige un cartel de la lista.');

    $lista = leerJSON('actividades');
    $lista[] = [
        'id' => nuevoId($lista), 'titulo' => obtenerCampo('titulo'), 'descripcion' => obtenerCampo('descripcion'),
        'fecha' => obtenerCampo('fecha'), 'hora' => obtenerCampo('hora'),
        'municipio' => obtenerCampo('municipio'), 'lugar' => obtenerCampo('lugar'),
        'precio' => round($precio, 2), 'aforo' => $aforo,
        'imagen' => 'imagenes/actividades/'.obtenerCampo('cartel').'.jpg'
    ];
    guardarJSON('actividades', $lista);
    redirigir('gestionarActividades', 'Actividad guardada.');
}

if ($pagina === 'comprar') {
    // El formulario solo envía la cantidad. El precio sale del catálogo y el usuario de la sesión.
    $cantidad = filter_var(obtenerCampo('cantidad'), FILTER_VALIDATE_INT);
    if ($actividad['pasada']) throw new Exception('Actividad no disponible.');
    if ($cantidad === false || $cantidad < 1 || $cantidad > $actividad['disponibles']) {
        throw new Exception('Cantidad incorrecta. Quedan '.$actividad['disponibles'].' entradas.');
    }
    $compras = leerJSON('compras');
    $compras[] = [
        'id' => nuevoId($compras), 'usuarioId' => $_SESSION['usuarioId'], 'actividadId' => $id,
        'cantidad' => $cantidad, 'precioUnitario' => $actividad['precio'], 'fechaCompra' => date('Y-m-d H:i')
    ];
    guardarJSON('compras', $compras);
    redirigir('misEntradas', 'Compra simulada confirmada. Total: '.euros($cantidad * $actividad['precio']));
}
