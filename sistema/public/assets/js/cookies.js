/**
 * Aviso de cookies. La elección queda seis meses en la cookie "cookies_elegidas" (todas o necesarias);
 * el servidor la lee con acepta_mapa() para mostrar o no el mapa de Google.
 */
(() => {
    const aviso = document.getElementById('cookies');
    if (!aviso) return;
    const titulo = document.getElementById('cookies-titulo');
    const opciones = document.getElementById('cookies-opciones');
    const mapa = document.getElementById('cookies-mapa');
    const ver = aviso.querySelector('.cookies-ver');
    const guardar = aviso.querySelector('.cookies-guardar');
    let volverA = null;

    const elegido = () => (document.cookie.match(/(?:^|; )cookies_elegidas=(todas|necesarias)/) || [])[1] || '';

    function detalle(abierto) {
        opciones.hidden = guardar.hidden = !abierto;
        ver.setAttribute('aria-expanded', abierto);
        ver.textContent = abierto ? 'Ocultar el detalle' : 'Ver y elegir';
    }

    function cerrar() {
        aviso.hidden = true;
        if (volverA) volverA.focus();
        volverA = null;
    }

    function mostrarMapa(si) {
        const lugar = document.querySelector('[data-mapa]');
        if (!lugar) return;
        const puesto = lugar.querySelector('iframe');
        if (!si) {
            if (puesto) location.reload(); // lo que Google ya cargó se va con la página
            return;
        }
        if (puesto) return;
        const marco = document.createElement('iframe');
        marco.src = lugar.dataset.mapa;
        marco.title = 'Mapa: dónde estamos';
        marco.height = 220;
        marco.allowFullscreen = true;
        marco.referrerPolicy = 'no-referrer-when-downgrade';
        lugar.replaceChildren(marco);
    }

    function elegir(valor) {
        const carpeta = location.pathname.replace(/[^/]*$/, '');
        document.cookie = `cookies_elegidas=${valor}; path=${carpeta}; max-age=15552000; SameSite=Lax${location.protocol === 'https:' ? '; Secure' : ''}`;
        cerrar();
        mostrarMapa(valor === 'todas');
    }

    aviso.addEventListener('click', (e) => {
        const boton = e.target.closest('[data-cookies-elegir]');
        if (boton) elegir(boton.dataset.cookiesElegir === 'marcadas' ? (mapa.checked ? 'todas' : 'necesarias') : boton.dataset.cookiesElegir);
    });
    ver.addEventListener('click', () => detalle(opciones.hidden));
    aviso.addEventListener('keydown', (e) => { if (e.key === 'Escape' && elegido()) cerrar(); });

    document.addEventListener('click', (e) => {
        if (e.target.closest('[data-cookies-mapa]')) elegir('todas');
        const abrir = e.target.closest('[data-cookies-abrir]');
        if (!abrir) return;
        volverA = abrir;
        mapa.checked = elegido() === 'todas';
        detalle(true);
        aviso.hidden = false;
        titulo.focus();
    });

    if (!elegido()) aviso.hidden = false;
})();
