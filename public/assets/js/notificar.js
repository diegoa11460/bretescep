/**
 * Notificaciones: una burbuja que sale de abajo del menú, se abre para mostrar el mensaje y se va sola.
 *   notificar({ titulo: 'Agregado al carrito', texto: 'Báscula Modelo A', boton: 'Ver carrito', alTocar: abrirCarrito });
 * Es para avisar que algo salió bien. Los errores van fijos en la página, así da tiempo a leerlos.
 */
window.notificar = (function () {
    const DURACION = 5000;
    const RESORTE  = 'linear(0, 0.065, 0.211, 0.387, 0.559, 0.708, 0.827, 0.914, 0.974, 1.011, 1.03, 1.038, 1.038, 1.033, 1.027, 1.02, 1.014, 1.008, 1.005, 1.002, 1, 0.999, 0.999, 0.999, 1)';
    const quieto   = matchMedia('(prefers-reduced-motion: reduce)');

    // Vacío desde el principio: así los lectores de pantalla anuncian lo que se agrega
    const zona = document.createElement('div');
    zona.className = 'burbujas';
    zona.setAttribute('role', 'status');
    // El filtro une la burbuja del título con la del mensaje, como si fueran una sola gota
    zona.innerHTML = '<svg width="0" height="0" aria-hidden="true"><filter id="burbuja-gota" color-interpolation-filters="sRGB">'
        + '<feGaussianBlur in="SourceGraphic" stdDeviation="7" result="b"/>'
        + '<feColorMatrix in="b" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 22 -9" result="g"/>'
        + '<feComposite in="SourceGraphic" in2="g" operator="atop"/></filter></svg>';
    document.body.append(zona);

    let nota = null, reloj = null, salida = null;

    function crear() {
        const n = document.createElement('div');
        n.className = 'burbuja';
        n.innerHTML = '<div class="burbuja-fondo" aria-hidden="true"><span class="burbuja-pildora"></span><span class="burbuja-cuerpo"></span></div>'
            + '<div class="burbuja-titulo"><i class="fas" aria-hidden="true"></i><strong></strong></div>'
            + '<div class="burbuja-texto"><p></p><button type="button"></button></div>';
        n.addEventListener('pointerenter', () => clearTimeout(reloj));
        n.addEventListener('pointerleave', contar);
        n.addEventListener('focusin', () => clearTimeout(reloj));
        n.addEventListener('focusout', contar);
        return n;
    }

    const parte = nombre => nota.querySelector('.burbuja-' + nombre);
    const contar = () => { clearTimeout(reloj); reloj = setTimeout(cerrar, DURACION); };

    /** Cómo se ve el mensaje cuando todavía está escondido detrás del título. */
    function plegado() {
        return `scale(${parte('pildora').offsetWidth / (parte('cuerpo').offsetWidth || 1)}, 0.1)`;
    }

    function mostrar(datos) {
        const nueva = !nota;
        clearTimeout(salida);
        if (nueva) nota = crear();
        else nota.getAnimations({ subtree: true }).forEach(a => a.cancel()); // llegó otra: se aprovecha la que está

        parte('titulo').querySelector('i').className = 'fas ' + (datos.icono || 'fa-check');
        parte('titulo').querySelector('strong').textContent = datos.titulo;
        parte('texto').querySelector('p').textContent = datos.texto || '';
        const boton = parte('texto').querySelector('button');
        boton.hidden = !datos.boton;
        boton.textContent = datos.boton || '';
        boton.onclick = () => { cerrar(); datos.alTocar(); };
        nota.classList.toggle('corta', !datos.texto && !datos.boton);
        if (nueva) zona.append(nota);
        parte('pildora').style.width = parte('titulo').offsetWidth + 'px';

        if (quieto.matches) {
            if (nueva) nota.animate({ opacity: [0, 1] }, 200);
        } else if (nueva) {
            const entra = { duration: 520, easing: RESORTE, fill: 'backwards' };
            parte('pildora').animate({ transform: ['translateY(-46px) scale(0.7)', 'none'] }, entra);
            parte('titulo').animate({ transform: ['translateY(-46px)', 'none'], opacity: [0, 1] }, entra);
            parte('cuerpo').animate([{ transform: plegado(), opacity: 0 }, { opacity: 1, offset: 0.04 }, { transform: 'none', opacity: 1 }], { duration: 620, delay: 260, easing: RESORTE, fill: 'backwards' });
            parte('texto').animate({ opacity: [0, 1], transform: ['translateY(-8px)', 'none'] }, { duration: 260, delay: 420, easing: 'ease-out', fill: 'backwards' });
        } else {
            nota.animate({ transform: ['scale(0.97)', 'none'] }, { duration: 420, easing: RESORTE });
        }
        contar();
    }

    function cerrar() {
        clearTimeout(reloj);
        clearTimeout(salida);
        if (!nota) return;
        const sacar = () => { nota.remove(); nota = null; };
        if (quieto.matches) return sacar();
        const sale = { duration: 240, easing: 'cubic-bezier(0.77, 0, 0.175, 1)', fill: 'forwards' };
        parte('texto').animate({ opacity: 0 }, { duration: 120, fill: 'forwards' });
        parte('cuerpo').animate({ transform: plegado() }, sale);
        nota.animate({ transform: 'translateY(-30px) scale(0.9)', opacity: 0 }, { ...sale, delay: 190, duration: 200 });
        salida = setTimeout(sacar, 400); // si llega otra antes, se aprovecha esta
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrar(); });

    /** "Cambios guardados. El producto pasó a la Tienda." → la primera frase es el título, si es corta. */
    function separar(aviso) {
        const [primera, ...resto] = aviso.trim().split(/(?<=\.)\s+(?=\p{Lu})/u);
        return primera.length <= 28 ? { titulo: primera.replace(/\.$/, ''), texto: resto.join(' ') } : { titulo: '¡Listo!', texto: aviso.trim() };
    }

    // Avisos que deja el servidor después de guardar algo. Sin JavaScript se ven fijos en la página
    document.querySelectorAll('[data-notificar]').forEach(function (aviso) {
        aviso.remove();
        mostrar(aviso.dataset.notificar ? { titulo: aviso.dataset.notificar, texto: aviso.textContent } : separar(aviso.textContent));
    });

    return mostrar;
})();
