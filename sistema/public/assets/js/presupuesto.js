// Equipamientos: antes de WhatsApp, un formulario corto que queda anotado en el panel
(function () {
    const ventana = document.getElementById('presupuesto');
    if (!ventana || !ventana.showModal) return; // los botones siguen abriendo WhatsApp directo
    const form  = ventana.querySelector('form');
    const listo = ventana.querySelector('.presupuesto-listo');

    document.addEventListener('click', function (e) {
        const enlace = e.target.closest('[data-presupuesto]');
        if (!enlace || e.ctrlKey || e.metaKey || e.shiftKey) return;
        e.preventDefault();
        form.elements.producto.value = enlace.dataset.presupuesto;
        ventana.querySelector('.presupuesto-sobre strong').textContent = enlace.dataset.presupuesto;
        ventana.querySelector('.presupuesto-directo').href = enlace.href;
        form.hidden = false;
        listo.hidden = true;
        ventana.showModal();
        ventana.scrollTop = 0;
    });

    // WhatsApp se abre en otra pestaña: acá queda el aviso. Lo escrito sirve para pedir otro equipamiento
    form.addEventListener('submit', function () {
        setTimeout(function () {
            form.hidden = true;
            listo.hidden = false;
            listo.querySelector('button').focus();
        });
    });

    const cerrar = () => ventana.close();
    ventana.querySelector('.carrito-cerrar').addEventListener('click', cerrar);
    listo.querySelector('button').addEventListener('click', cerrar);
    ventana.querySelector('.presupuesto-directo').addEventListener('click', cerrar);
    ventana.addEventListener('mousedown', e => { if (e.target === ventana) cerrar(); }); // tocar afuera
})();
