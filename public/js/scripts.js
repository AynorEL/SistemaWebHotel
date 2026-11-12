// Confirmación para acciones destructivas: <form data-confirmar="¿Seguro?">
document.addEventListener('submit', function (ev) {
    var msg = ev.target.getAttribute('data-confirmar');
    if (msg && !window.confirm(msg)) ev.preventDefault();
});
// Calcula noches y total estimado en el formulario de reserva
(function () {
    var f = document.getElementById('formReserva');
    if (!f) return;
    var hab = f.querySelector('[name=id_habitacion]');
    var ini = f.querySelector('[name=fecha_inicio]');
    var sal = f.querySelector('[name=fecha_salida]');
    var precio = f.querySelector('[name=precio]');
    var info = document.getElementById('infoNoches');
    function calcular() {
        var opt = hab.options[hab.selectedIndex];
        var tarifa = opt ? parseFloat(opt.getAttribute('data-precio') || '0') : 0;
        if (!ini.value || !sal.value) return;
        var noches = Math.round((new Date(sal.value) - new Date(ini.value)) / 86400000);
        if (noches > 0) {
            info.textContent = noches + ' noche(s) × S/ ' + tarifa.toFixed(2);
            if (!precio.dataset.editado) precio.value = (noches * tarifa).toFixed(2);
        } else {
            info.textContent = 'La salida debe ser posterior a la llegada';
        }
    }
    precio.addEventListener('input', function () { precio.dataset.editado = '1'; });
    [hab, ini, sal].forEach(function (el) { el.addEventListener('change', calcular); });
    calcular();
})();
