<?php $lista = obtenerActividades(); ?>
<h1>Gestión de actividades</h1>
<a class="boton" href="portal.php?action=formularioActividad">Nueva actividad</a>
<div class="tabla">
<table>
    <thead><tr><th>Actividad</th><th>Fecha</th><th>Recinto</th><th>Plazas libres</th></tr></thead>
    <tbody>
    <?php foreach ($lista as $a): ?>
        <tr>
            <td><a href="portal.php?action=detalleActividad&amp;id=<?= $a['id'] ?>"><?= escaparHTML($a['titulo']) ?></a></td>
            <td><?= fecha($a['fecha']) ?></td>
            <td><?= escaparHTML($a['lugar']) ?></td>
            <td><?= $a['disponibles'] ?> de <?= $a['aforo'] ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
