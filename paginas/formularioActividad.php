<h1>Nueva actividad</h1>
<form class="panel formulario" method="post">
    <?php token() ?>
    <label>Título <input name="titulo" required maxlength="80" value="<?= h(campo('titulo')) ?>"></label>
    <label>Descripción <textarea name="descripcion" rows="3" required><?= h(campo('descripcion')) ?></textarea></label>
    <div class="par">
        <label>Fecha <input type="date" name="fecha" required value="<?= h(campo('fecha')) ?>"></label>
        <label>Hora <input type="time" name="hora" required value="<?= h(campo('hora')) ?>"></label>
        <label>Municipio <input name="municipio" required value="<?= h(campo('municipio')) ?>"></label>
        <label>Recinto <input name="lugar" required value="<?= h(campo('lugar')) ?>"></label>
        <label>Precio en euros <input type="number" name="precio" required min="0" max="99999.99" step="0.01" value="<?= h(campo('precio')) ?>"></label>
        <label>Aforo total <input type="number" name="aforo" min="0" required value="<?= h(campo('aforo')) ?>"></label>
    </div>
    <label>Cartel
        <select name="cartel">
            <?php foreach ($carteles as $cartel): ?>
                <option value="<?= $cartel ?>" <?= campo('cartel') === $cartel ? 'selected' : '' ?>><?= ucfirst($cartel) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <button>Guardar actividad</button>
    <a href="portal.php?action=gestionarActividades">Cancelar</a>
</form>
