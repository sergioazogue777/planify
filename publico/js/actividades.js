const buscador = document.querySelector('#buscador');
const resultados = document.querySelector('#resultados');
const estado = document.querySelector('#estado');

function crearTarjeta(a) {
    const enlace = document.createElement('a');
    enlace.className = 'tarjeta';
    enlace.href = 'portal.php?action=detalleActividad&id=' + a.id;
    const imagen = document.createElement('img');
    imagen.src = a.imagen;
    imagen.alt = ''; // El propio enlace ya incluye el título.
    const fecha = document.createElement('span');
    fecha.textContent = fechaCorta(a.fecha) + ' · ' + a.hora + ' h';
    const titulo = document.createElement('h2');
    titulo.textContent = a.titulo;
    const lugar = document.createElement('span');
    lugar.textContent = a.lugar + ', ' + a.municipio;
    const precio = document.createElement('b');
    precio.textContent = a.precio ? a.precio.toFixed(2).replace('.', ',') + ' €' : 'Gratis';
    if (!a.disponibles) precio.textContent = 'Agotada';
    if (a.pasada) precio.textContent = 'Finalizada';
    enlace.append(imagen, fecha, titulo, lugar, precio);
    return enlace;
}

// Un campo vacío significa que ese filtro no se aplica.
async function buscarActividades() {
    const fecha = document.querySelector('#fecha').value;
    const lugar = document.querySelector('#lugar').value.trim().toLowerCase();
    resultados.textContent = '';
    estado.textContent = 'Buscando…';
    try {
        const lista = await pedirDatos('actividades');
        let total = 0;
        for (const a of lista) {
            const sitio = (a.municipio + ' ' + a.lugar).toLowerCase();
            const porFecha = fecha === '' || fecha === a.fecha;
            const porLugar = lugar === '' || sitio.includes(lugar);
            if (porFecha && porLugar) {
                resultados.append(crearTarjeta(a));
                total++;
            }
        }
        estado.textContent = total ? 'Resultados: ' + total : 'No hay actividades con esos filtros.';
    } catch {
        estado.textContent = 'No se han podido cargar las actividades. Vuelve a pulsar Buscar.';
    }
}

buscador.addEventListener('submit', function (evento) {
    // Evitamos que el navegador recargue la página porque actualizamos la lista con Fetch.
    evento.preventDefault();
    buscarActividades();
});
buscarActividades();
