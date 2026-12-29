<h1>Nueva actividad</h1>
<form class="panel formulario" method="post">
    <label>Título <input name="titulo" required maxlength="80" value="<?= escaparHTML(obtenerCampo('titulo')) ?>"></label>
    <label>Descripción <textarea name="descripcion" rows="3" required><?= escaparHTML(obtenerCampo('descripcion')) ?></textarea></label>
    <div class="par">
        <label>Fecha <input type="date" name="fecha" required value="<?= escaparHTML(obtenerCampo('fecha')) ?>"></label>
        <label>Hora <input type="time" name="hora" required value="<?= escaparHTML(obtenerCampo('hora')) ?>"></label>
        <label>Municipio <input name="municipio" required value="<?= escaparHTML(obtenerCampo('municipio')) ?>"></label>
        <label>Recinto <input name="lugar" required value="<?= escaparHTML(obtenerCampo('lugar')) ?>"></label>
        <label>Precio en euros <input type="number" name="precio" required min="0" max="99999.99" step="0.01" value="<?= escaparHTML(obtenerCampo('precio')) ?>"></label>
        <label>Aforo total <input type="number" name="aforo" min="0" required value="<?= escaparHTML(obtenerCampo('aforo')) ?>"></label>
    </div>
    <label>Cartel
        <select name="cartel">
            <?php foreach ($carteles as $cartel): ?>
                <option value="<?= $cartel ?>" <?= obtenerCampo('cartel') === $cartel ? 'selected' : '' ?>><?= ucfirst($cartel) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <button>Guardar actividad</button>
    <a href="portal.php?action=gestionarActividades">Cancelar</a>
</form>
