<?php $usuarios = leer('usuarios'); ?>
<h1>Usuarios registrados</h1>
<div class="tabla">
<table>
    <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Novedades</th></tr></thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= h($u['nombre']) ?></td>
            <td><?= h($u['email']) ?></td>
            <td><?= h($u['rol']) ?></td>
            <td><?= $u['suscrito'] ? 'Sí' : 'No' ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
