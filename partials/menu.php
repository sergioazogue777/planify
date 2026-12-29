        <nav aria-label="Principal">
            <?php
            $enlaces = ['home'=>'Inicio', 'actividades'=>'Actividades', 'juego'=>'Juego'];
            if ($rol === 'usuario') $enlaces['misEntradas'] = 'Mis entradas';
            if ($rol === 'admin') {
                $enlaces['gestionarActividades'] = 'Gestionar';
                $enlaces['listarUsuarios'] = 'Usuarios';
            }
            if ($rol !== 'visitante') $enlaces['personalizar'] = 'Preferencias';
            foreach ($enlaces as $accion => $nombre): ?>
                <a href="portal.php?action=<?= $accion ?>" <?= $pagina === $accion ? 'aria-current="page"' : '' ?>><?= $nombre ?></a>
            <?php endforeach ?>
        </nav>
        <div class="cuenta">
        <?php if ($rol === 'visitante'): ?>
            <a href="portal.php?action=login">Entrar</a>
            <a class="boton" href="portal.php?action=registro">Crear cuenta</a>
        <?php else: ?>
            <span><?= h($_SESSION['nombre']) ?></span>
            <form method="post" action="portal.php">
                <?php token() ?>
                <button name="salir" value="si">Salir</button>
            </form>
        <?php endif ?>
        </div>
    </div>
</header>
