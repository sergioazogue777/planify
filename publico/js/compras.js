const cantidad = document.querySelector('#cantidad');
if (cantidad) {
    cantidad.addEventListener('input', function () {
        const total = document.querySelector('#total');
        const importe = Number(cantidad.dataset.precio) * Number(cantidad.value);
        total.textContent = cantidad.validity.valid ? importe.toFixed(2).replace('.', ',') + ' €' : 'Revisa la cantidad';
    });
}
