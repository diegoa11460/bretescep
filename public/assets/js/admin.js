/* Panel de administración */

/* ===== Menú en el celular ===== */
document.querySelector('.menu-boton').addEventListener('click', function () {
    const abierto = document.querySelector('.barra').classList.toggle('abierta');
    this.setAttribute('aria-expanded', abierto);
});

/* ===== Menús "Más": uno a la vez, y se cierran al tocar afuera o con Escape ===== */
document.addEventListener('click', e => {
    document.querySelectorAll('.mas[open]').forEach(menu => {
        if (!menu.contains(e.target)) menu.open = false;
    });
});
document.addEventListener('keydown', e => {
    const menu = e.key === 'Escape' && document.querySelector('.mas[open]');
    if (menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    }
});

/* ===== Pregunta antes de borrar, o de dar una contraseña nueva =====
   Los botones de borrar son type="button": sin este archivo no hacen nada, en vez de borrar sin preguntar. */
const pregunta = document.createElement('dialog');
pregunta.className = 'pregunta';
pregunta.setAttribute('aria-labelledby', 'pregunta-titulo');
pregunta.innerHTML = `<form method="dialog"><h2 id="pregunta-titulo"></h2><p></p>
    <div><button class="boton-suave" value="no" autofocus>Cancelar</button><button class="boton-peligro" value="si">Eliminar</button></div></form>`;
document.body.append(pregunta);
let botonBorrar = null;

document.addEventListener('click', e => {
    const boton = e.target.closest('[data-pregunta]');
    if (!boton || boton.type === 'submit') return;
    botonBorrar = boton;
    boton.closest('.mas')?.removeAttribute('open');
    pregunta.querySelector('h2').textContent = boton.dataset.pregunta;
    pregunta.querySelector('p').textContent = boton.dataset.detalle || 'No se puede deshacer.';
    const seguir = pregunta.querySelector('[value=si]');
    seguir.textContent = boton.dataset.boton || 'Eliminar';
    seguir.className = boton.dataset.boton ? 'boton' : 'boton-peligro';
    pregunta.returnValue = 'no';
    pregunta.showModal();
});
pregunta.addEventListener('click', e => {
    if (e.target === pregunta) {
        const caja = pregunta.getBoundingClientRect();
        if (e.clientX < caja.left || e.clientX > caja.right || e.clientY < caja.top || e.clientY > caja.bottom) pregunta.close('no');
    }
});
pregunta.addEventListener('close', () => {
    if (pregunta.returnValue !== 'si') return;
    sinGuardar = false;
    botonBorrar.type = 'submit';
    botonBorrar.form.requestSubmit(botonBorrar);
});

/* ===== Cambios sin guardar: el navegador avisa antes de salir ===== */
let sinGuardar = false;
document.querySelectorAll('form[data-cambios]').forEach(form => {
    form.addEventListener('input', () => { sinGuardar = true; });
    form.addEventListener('submit', () => { sinGuardar = false; });
});
addEventListener('beforeunload', e => {
    if (sinGuardar) e.preventDefault();
});

/* ===== Buscar y filtrar una lista sin recargar ===== */
const herramientas = document.querySelector('[data-filtrar]');
if (herramientas) {
    const simple = texto => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    const filas = [...document.querySelectorAll(herramientas.dataset.filtrar)].map(fila => ({ fila, texto: simple(fila.querySelector('.lista-nombre').textContent) }));
    const buscar = herramientas.querySelector('input');
    const botones = [...herramientas.querySelectorAll('[data-ver]')];
    let ver = '';

    const filtrar = () => {
        const palabras = simple(buscar.value).split(/\s+/);
        let hay = false;
        filas.forEach(({ fila, texto }) => {
            const va = (!ver || fila.dataset.es.split(' ').includes(ver)) && palabras.every(p => texto.includes(p));
            fila.hidden = !va;
            hay ||= va;
        });
        document.querySelectorAll('.grupo').forEach(grupo => { grupo.hidden = !grupo.querySelector('li:not([hidden])'); });
        document.querySelector('.sin-resultados').hidden = hay;
    };
    const elegir = boton => {
        ver = boton.dataset.ver;
        botones.forEach(b => b.setAttribute('aria-pressed', b === boton));
        filtrar();
    };
    buscar.addEventListener('input', filtrar);
    botones.forEach(b => b.addEventListener('click', () => elegir(b)));

    const pedido = new URLSearchParams(location.search).get('ver');
    const inicial = pedido && botones.find(b => b.dataset.ver === pedido);
    if (inicial) elegir(inicial);
}

/* ===== Zona de fotos: qué se eligió, y aviso antes de subir si no sirve ===== */
document.querySelectorAll('.zona').forEach(zona => {
    const campo = zona.querySelector('input');
    const texto = zona.querySelector('[data-elegido]');
    const original = texto.textContent;
    const foto = (zona.closest('.campo-foto') || document.querySelector('.tarjeta'))?.querySelector('[data-foto]');
    const anterior = foto?.getAttribute('src');

    ['dragenter', 'dragover'].forEach(tipo => zona.addEventListener(tipo, () => zona.classList.add('encima')));
    ['dragleave', 'drop'].forEach(tipo => zona.addEventListener(tipo, () => zona.classList.remove('encima')));

    campo.addEventListener('change', () => {
        const archivos = [...campo.files];
        const mala = archivos.find(a => !['image/jpeg', 'image/png', 'image/webp'].includes(a.type) || a.size > 5 * 1024 * 1024);
        zona.classList.toggle('mal', !!mala);
        if (mala) {
            texto.textContent = `${mala.name}: ${mala.size > 5 * 1024 * 1024 ? 'pesa más de 5 MB' : 'no es JPG, PNG ni WEBP'}. Elegí otra.`;
            campo.value = '';
        } else {
            texto.textContent = !archivos.length ? original : archivos.length === 1 ? archivos[0].name : `${archivos.length} fotos elegidas`;
        }
        if (foto) {
            const elegida = !mala && archivos[0];
            if (elegida) foto.src = URL.createObjectURL(elegida);
            else if (anterior) foto.src = anterior;
            else foto.removeAttribute('src');
            foto.hidden = !elegida && !anterior;
            const vacia = document.querySelector('.tarjeta-sin-foto');
            if (vacia) vacia.hidden = !foto.hidden;
        }
    });
});

/* ===== Vista previa del producto ===== */
const tarjeta = document.querySelector('.tarjeta');
if (tarjeta) {
    const form = tarjeta.closest('form');
    const poner = (nombre, valor) => { tarjeta.querySelector(`[data-${nombre}]`).textContent = valor; };
    const monto = () => {
        const digitos = form.precio.value.trim().replace(/^gs\.?\s*/i, '').replace(/\./g, '');
        return /^[1-9]\d{0,8}$/.test(digitos) ? digitos.replace(/\B(?=(\d{3})+$)/g, '.') : '';
    };
    const dibujar = () => {
        const precio = monto();
        const stock = form.stock.value.trim();
        const tienda = !!precio || form.precio.required;
        const agotado = tienda && stock !== '' && Number(stock) === 0;
        poner('etiqueta', form.categoria_id.selectedOptions[0]?.dataset.etiqueta || '');
        poner('titulo', form.titulo.value.trim() || 'Título en la tarjeta');
        poner('precio', precio ? 'Gs. ' + precio : tienda ? 'Gs. —' : '');
        poner('stock', tienda && stock !== '' ? (agotado ? 'Se terminó el stock' : 'Disponibles: ' + Number(stock)) : '');
        poner('descripcion', form.descripcion.value.trim());
        poner('boton', !tienda ? 'Me interesa' : agotado ? 'Agotado' : 'Agregar');
        tarjeta.classList.toggle('agotado', agotado);
        document.querySelector('[data-donde]').textContent = tienda ? 'la Tienda' : 'Equipamientos';
        document.querySelector('[data-oculto]').hidden = form.activo.checked;
    };
    form.addEventListener('input', dibujar);
    // 1500000 pasa a 1.500.000 al salir del campo
    form.precio.addEventListener('change', () => { form.precio.value = monto() || form.precio.value; });
    dibujar();
}

/* ===== Usuarios: "Guardar" aparece recién cuando el rol cambia ===== */
document.querySelectorAll('.usuarios form').forEach(form => {
    const guardar = form.querySelector('[type=submit]');
    const antes = form.rol.value;
    const mostrar = () => { guardar.hidden = form.rol.value === antes; };
    form.rol.addEventListener('change', mostrar);
    mostrar();
});

/* ===== Datos del sitio: marca en el índice la parte que se está viendo ===== */
const indice = document.querySelectorAll('.indice a');
if (indice.length) {
    const partes = [...indice].map(a => document.querySelector(a.hash));
    const marcar = () => {
        const final = innerHeight + scrollY >= document.documentElement.scrollHeight - 4;
        const actual = final ? partes.length - 1 : Math.max(0, partes.findLastIndex(p => p.getBoundingClientRect().top < 160));
        indice.forEach((a, i) => a.classList.toggle('activa', i === actual));
    };
    addEventListener('scroll', marcar, { passive: true });
    marcar();
}
