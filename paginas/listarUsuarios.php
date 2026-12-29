<?php $usuarios = leerJSON('usuarios'); ?>
<h1>Usuarios registrados</h1>
<div class="tabla">
<table>
    <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Novedades</th></tr></thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= escaparHTML($u['nombre']) ?></td>
            <td><?= escaparHTML($u['email']) ?></td>
            <td><?= escaparHTML($u['rol']) ?></td>
            <td><?= $u['suscrito'] ? 'Sí' : 'No' ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
