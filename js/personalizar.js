// Usamos el ID para que dos personas en el mismo ordenador tengan su propia letra.
const pagina = document.documentElement;
const usuario = pagina.dataset.usuario;
if (usuario !== '0') {
    const clave = 'letra_' + usuario;
    const selector = document.querySelector('#letra');
    pagina.dataset.letra = localStorage.getItem(clave) || 'normal';
    if (selector) {
        selector.value = pagina.dataset.letra;
        selector.addEventListener('change', function () {
            pagina.dataset.letra = selector.value;
            localStorage.setItem(clave, selector.value);
        });
    }
}
