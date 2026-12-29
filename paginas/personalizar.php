<?php $cuenta = buscar(leer('usuarios'), $_SESSION['usuarioId']); ?>
<h1>Preferencias</h1>
<form class="panel formulario" method="post">
    <?php token() ?>
    <label>Tamaño de letra en este navegador
        <select id="letra">
            <option value="normal">Normal</option>
            <option value="grande">Grande</option>
        </select>
    </label>
    <small>El tamaño se guarda al cambiarlo.</small>
    <label><input type="checkbox" name="suscrito" <?= $cuenta['suscrito'] ? 'checked' : '' ?>> Recibir noticias por correo (simulado)</label>
    <button>Guardar suscripción</button>
</form>
