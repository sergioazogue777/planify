<h1>Actividades</h1>
<form id="buscador" class="panel filtros">
    <label>Fecha <input type="date" name="fecha" id="fecha"></label>
    <label>Municipio o recinto <input name="lugar" id="lugar" placeholder="Ej. Castellón"></label>
    <button>Buscar</button>
    <a href="portal.php?action=actividades">Ver todas</a>
</form>
<p id="estado" role="status">Cargando actividades…</p>
<div id="resultados" class="tarjetas"></div>
