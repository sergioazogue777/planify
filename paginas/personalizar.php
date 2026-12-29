<?php $cuenta = buscarPorId(leerJSON('usuarios'), $_SESSION['usuarioId']); ?>
<h1>Preferencias</h1>
<form class="panel formulario" method="post">
    <label>Tamaño de letra en este navegador
        <select id="letra">
            <option value="normal">Normal</option>
            <option value="grande">Grande</option>
        </select>
    </label>
    <small>Se guarda automáticamente.</small>
    <label><input type="checkbox" name="suscrito" <?= $cuenta['suscrito'] ? 'checked' : '' ?>> Recibir novedades por correo (simulado)</label>
    <button>Guardar suscripción</button>
</form>
