<!doctype html>
<html lang="es" data-usuario="<?= (int)($_SESSION['usuarioId'] ?? 0) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escaparHTML($titulos[$pagina] ?? 'Aviso') ?> | Planify</title>
    <link rel="stylesheet" href="css/estilo.css">
    <script defer src="js/portal.js"></script>
    <script defer src="js/personalizar.js"></script>
    <?php if ($pagina === 'actividades'): ?><script defer src="js/actividades.js"></script><?php endif ?>
    <?php if ($pagina === 'comprar'): ?><script defer src="js/compras.js"></script><?php endif ?>
    <?php if ($pagina === 'juego'): ?><script defer src="js/juego.js"></script><?php endif ?>
</head>
<body>
<a href="#contenido" class="saltar">Saltar al contenido</a>
<header>
    <div class="contenedor barra">
        <a href="portal.php"><img src="imagenes/logo.png" width="154" alt="Planify, inicio"></a>
