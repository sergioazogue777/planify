<?php
$compras = leerJSON('compras');
$actividades = leerJSON('actividades');
$propias = [];
foreach ($compras as $compra) {
    if ($compra['usuarioId'] === $_SESSION['usuarioId']) $propias[] = $compra;
}
?>
<h1>Mis entradas</h1>
<?php if (empty($propias)): ?>
    <p>Todavía no tienes entradas. <a href="portal.php?action=actividades">Ver la agenda</a></p>
<?php else: ?>
<div class="tabla">
<table>
    <thead><tr><th>Compra</th><th>Actividad</th><th>Fecha del evento</th><th>Cantidad</th><th>Total</th></tr></thead>
    <tbody>
    <?php foreach (array_reverse($propias) as $c):
        $a = buscarPorId($actividades, $c['actividadId']); ?>
        <tr>
            <td>#<?= $c['id'] ?></td>
            <td><a href="portal.php?action=detalleActividad&amp;id=<?= $a['id'] ?>"><?= escaparHTML($a['titulo']) ?></a></td>
            <td><?= fecha($a['fecha']) ?> a las <?= escaparHTML($a['hora']) ?></td>
            <td><?= $c['cantidad'] ?></td>
            <td><?= euros($c['cantidad'] * $c['precioUnitario']) ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
<?php endif ?>
