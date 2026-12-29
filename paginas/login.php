<h1>Iniciar sesión</h1>
<form class="panel formulario" method="post">
    <label>Correo <input type="email" name="email" autocomplete="username" required value="<?= escaparHTML(obtenerCampo('email')) ?>"></label>
    <label>Contraseña <input type="password" name="clave" autocomplete="current-password" required></label>
    <button>Entrar</button>
    <a href="portal.php?action=registro">Crear una cuenta</a>
</form>
