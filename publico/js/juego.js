const canvas = document.querySelector('#tablero');
const ctx = canvas.getContext('2d');
const iniciar = document.querySelector('#iniciar');
const estadoJuego = document.querySelector('#estadoJuego');
let correcta = 0;
let puntos = 0;
let ronda = 0;
let puedeElegir = false;

// Dibujamos tres rectángulos de 200 píxeles de ancho.
function dibujar(visible) {
    ctx.fillStyle = '#000b30';
    ctx.fillRect(0, 0, 600, 160);
    ctx.font = 'bold 24px -apple-system, BlinkMacSystemFont, system-ui, sans-serif';
    ctx.textAlign = 'center';
    for (let i = 1; i <= 3; i++) {
        const x = (i - 1) * 200;
        const entrada = visible && i === correcta;
        ctx.fillStyle = entrada ? '#ff6825' : '#263961';
        ctx.fillRect(x + 5, 5, 190, 150);
        ctx.fillStyle = entrada ? '#000b30' : 'white';
        ctx.fillText(entrada ? 'ENTRADA' : i, x + 100, 88);
    }
}

function nuevaRonda() {
    ronda++;
    correcta = 1 + Math.floor(Math.random() * 3);
    estadoJuego.textContent = 'Ronda ' + ronda + ' de 5. Memoriza la taquilla. Puntos: ' + puntos;
    dibujar(true);
    // Solo dejamos elegir cuando la entrada ya se ha ocultado.
    setTimeout(function () {
        dibujar(false);
        puedeElegir = true;
        estadoJuego.textContent = 'Elige una taquilla. Puntos: ' + puntos;
    }, 1000);
}

function elegir(numero) {
    if (!puedeElegir) return;
    puedeElegir = false;
    if (numero === correcta) puntos++;
    if (ronda < 5) {
        nuevaRonda();
    } else {
        estadoJuego.textContent = 'Fin de partida. Aciertos: ' + puntos + ' de 5.';
        iniciar.textContent = 'Volver a jugar';
        iniciar.disabled = false;
    }
}

canvas.addEventListener('click', function (evento) {
    // Dividimos el ancho que se ve en pantalla en tres partes iguales.
    const ancho = canvas.clientWidth / 3;
    elegir(1 + Math.floor(evento.offsetX / ancho));
});
document.addEventListener('keydown', function (evento) {
    if (['1', '2', '3'].includes(evento.key) && !evento.repeat) elegir(Number(evento.key));
});
iniciar.addEventListener('click', function () {
    iniciar.disabled = true;
    puntos = 0;
    ronda = 0;
    nuevaRonda();
});
dibujar(false);
