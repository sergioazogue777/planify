<h1>Comprar entradas</h1>
<h2><?= escaparHTML($actividad['titulo']) ?></h2>
<p><?= fecha($actividad['fecha']) ?> a las <?= escaparHTML($actividad['hora']) ?> en <?= escaparHTML($actividad['lugar']) ?></p>
<?php if ($actividad['pasada'] || !$actividad['disponibles']): ?>
    <p>La venta está cerrada.</p>
<?php else: ?>
    <form method="post" class="panel formulario">
        <span><?= euros($actividad['precio']) ?> por entrada (<?= $actividad['disponibles'] ?> <?= $actividad['disponibles'] === 1 ? 'disponible' : 'disponibles' ?>)</span>
        <label>Cantidad
            <input id="cantidad" name="cantidad" type="number" required min="1" value="1"
                   max="<?= $actividad['disponibles'] ?>" data-precio="<?= $actividad['precio'] ?>">
        </label>
        <strong>Total <output id="total" for="cantidad"><?= euros($actividad['precio']) ?></output></strong>
        <span>Compra simulada sin cargos.</span>
        <button>Confirmar compra</button>
    </form>
<?php endif ?>
<a href="portal.php?action=actividades">Volver a actividades</a>
