<h1>Crear cuenta</h1>
<form class="panel formulario" method="post">
    <?php token() ?>
    <p>Usa datos ficticios para esta práctica.</p>
    <label>Nombre <input name="nombre" required maxlength="40" value="<?= h(campo('nombre')) ?>"></label>
    <label>Correo <input type="email" name="email" required value="<?= h(campo('email')) ?>"></label>
    <label>Contraseña (mínimo 6 caracteres)
        <input type="password" name="clave" autocomplete="new-password" minlength="6" maxlength="72" required>
    </label>
    <label><input type="checkbox" name="suscrito" <?= isset($_POST['suscrito']) ? 'checked' : '' ?>> Recibir novedades (simulado)</label>
    <button>Registrarme</button>
    <a href="portal.php?action=login">Ya tengo cuenta</a>
</form>
