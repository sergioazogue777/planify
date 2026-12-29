<h1>Crear cuenta</h1>
<form class="panel formulario" method="post">
    <p>Usa datos ficticios para esta práctica.</p>
    <label>Nombre <input name="nombre" required maxlength="40" value="<?= escaparHTML(obtenerCampo('nombre')) ?>"></label>
    <label>Correo <input type="email" name="email" required value="<?= escaparHTML(obtenerCampo('email')) ?>"></label>
    <label>Contraseña (mínimo 7 caracteres y al menos un número)
        <input type="password" name="clave" autocomplete="new-password" minlength="7" maxlength="72"
               pattern=".*[0-9].*" title="Incluye al menos un número del 0 al 9" required>
    </label>
    <label><input type="checkbox" name="suscrito" <?= isset($_POST['suscrito']) ? 'checked' : '' ?>> Recibir novedades (simulado)</label>
    <button>Registrarme</button>
    <a href="portal.php?action=login">Ya tengo cuenta</a>
</form>
