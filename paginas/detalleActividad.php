<a class="enlace" href="portal.php?action=actividades">Volver a actividades</a>
<h1><?= escaparHTML($actividad['titulo']) ?></h1>
<div class="detalle panel">
    <img src="<?= escaparHTML($actividad['imagen']) ?>" alt="Cartel de <?= escaparHTML($actividad['titulo']) ?>">
    <div>
        <strong><?= fecha($actividad['fecha']) ?> a las <?= escaparHTML($actividad['hora']) ?></strong>
        <p><?= escaparHTML($actividad['lugar']) ?>, <?= escaparHTML($actividad['municipio']) ?></p>
        <p><?= escaparHTML($actividad['descripcion']) ?></p>
        <p><b><?= euros($actividad['precio']) ?></b> (<?= $actividad['disponibles'] ?> <?= $actividad['disponibles'] === 1 ? 'plaza libre' : 'plazas libres' ?>)</p>
        <?php if ($actividad['pasada']): ?>
            <b>Actividad finalizada</b>
        <?php elseif (!$actividad['disponibles']): ?>
            <b>Entradas agotadas</b>
        <?php elseif ($rol === 'usuario'): ?>
            <a class="boton" href="portal.php?action=comprar&amp;id=<?= $id ?>">Comprar entradas</a>
        <?php elseif ($rol === 'visitante'): ?>
            <a class="boton" href="portal.php?action=login">Entrar para comprar</a>
        <?php endif ?>
    </div>
</div>
