// Como en el B5, esperamos a recibir los datos antes de modificar el HTML.
async function pedirDatos(accion) {
    const respuesta = await fetch('apiPortal.php?action=' + accion);
    if (!respuesta.ok) throw new Error('No se pudieron leer los datos.');
    return await respuesta.json();
}

function fechaCorta(fecha) {
    return fecha.split('-').reverse().join('/');
}

async function cargarNoticias() {
    const zona = document.querySelector('#noticias');
    try {
        const noticias = await pedirDatos('noticias');
        zona.textContent = noticias.length ? '' : 'No hay noticias.';
        for (const noticia of noticias) {
            const titulo = document.createElement('h3');
            const texto = document.createElement('p');
            titulo.textContent = noticia.titulo;
            texto.textContent = noticia.texto;
            zona.append(titulo, texto);
        }
    } catch {
        zona.textContent = 'No se han podido cargar las noticias.';
    }
}

async function cargarGaleria() {
    const carga = document.querySelector('#carga');
    try {
        const lista = await pedirDatos('actividades');
        if (lista.length === 0) {
            carga.textContent = 'Aún no hay actividades.';
            return;
        }
        let indice = 0;
        let pausada = false;
        const pausa = document.querySelector('#pausa');

        function mostrar() {
            const a = lista[indice];
            document.querySelector('#foto').src = a.imagen;
            document.querySelector('#foto').alt = 'Cartel de ' + a.titulo;
            document.querySelector('#titulo').textContent = a.titulo;
            document.querySelector('#cuando').textContent = fechaCorta(a.fecha) + ' a las ' + a.hora + ' en ' + a.municipio;
            document.querySelector('#ficha').href = 'portal.php?action=detalleActividad&id=' + a.id;
        }

        function siguiente() {
            indice++;
            if (indice === lista.length) indice = 0;
            mostrar();
        }

        mostrar();
        carga.hidden = true;
        document.querySelector('#destacado').hidden = false;
        document.querySelector('#siguiente').addEventListener('click', siguiente);
        pausa.addEventListener('click', function () {
            pausada = !pausada;
            pausa.textContent = pausada ? 'Reproducir' : 'Pausar';
        });
        // Ya tenemos la lista. Cada cinco segundos cambiamos el cartel sin volver a pedirla.
        setInterval(function () {
            if (!pausada) siguiente();
        }, 5000);
    } catch {
        carga.textContent = 'La galería no está disponible.';
    }
}

cargarNoticias();
if (document.querySelector('#galeria')) cargarGaleria();
