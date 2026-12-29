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
    // data-impide: no se puede hacer, solo explica por qué
    seguir.hidden = 'impide' in boton.dataset;
    pregunta.querySelector('[value=no]').textContent = seguir.hidden ? 'Entendido' : 'Cancelar';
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
    saliendo = true;
    botonBorrar.type = 'submit';
    botonBorrar.form.requestSubmit(botonBorrar);
});

/* ===== Copiar un mensaje listo para pegar en el chat ===== */
document.querySelectorAll('[data-copiar]').forEach(boton => {
    // El navegador solo deja copiar en páginas seguras (https o localhost)
    if (!navigator.clipboard) { boton.hidden = true; return; }
    boton.addEventListener('click', () => {
        navigator.clipboard.writeText(boton.dataset.copiar.replace('{pagina}', new URL('../login', location.href).href)).then(
            () => notificar({ titulo: 'Copiado', texto: 'Pegalo en el chat con esa persona.' }),
            () => notificar({ titulo: 'No se pudo copiar', texto: 'Seleccioná los datos y copialos a mano.', icono: 'fa-exclamation' })
        );
    });
});

/* ===== Cambios sin guardar =====
   Al tocar un enlace pregunta el panel. Al cerrar la pestaña, recargar o volver atrás solo puede preguntar el navegador, con su propio cartel. */
let saliendo = false;
const formCambios = document.querySelector('form[data-cambios]');
const leerDatos = () => {
    const datos = {};
    for (const [nombre, valor] of new FormData(formCambios)) {
        if (nombre !== 'csrf') (datos[nombre] ??= []).push(valor instanceof File ? valor.name + valor.size : valor);
    }
    return datos;
};
const alAbrir = formCambios && leerDatos();
// Compara con lo que había: si escribió algo y lo dejó como estaba, no molesta
const cambiados = () => {
    if (!formCambios || saliendo) return [];
    const ahora = leerDatos();
    return [...new Set([...Object.keys(alAbrir), ...Object.keys(ahora)])].filter(n => String(alAbrir[n]) !== String(ahora[n]));
};

if (formCambios) {
    formCambios.addEventListener('submit', () => { saliendo = true; });
    addEventListener('beforeunload', e => {
        if (cambiados().length) e.preventDefault();
    });

    const salida = document.createElement('dialog');
    salida.className = 'pregunta salida';
    salida.setAttribute('aria-labelledby', 'salida-titulo');
    salida.innerHTML = `<form method="dialog"><h2 id="salida-titulo">¿Salir sin guardar?</h2><p></p>
        <div><button class="boton-suave" value="no">Seguir acá</button><button class="boton-suave perder" value="salir">Salir sin guardar</button><button class="boton" value="guardar" autofocus>Guardar y salir</button></div></form>`;
    document.body.append(salida);
    let destino = '';

    // El título que se ve al lado del campo: "Teléfono / WhatsApp"
    const tituloDe = nombre => {
        const campo = formCambios.elements[nombre];
        if (!campo) return '';
        if (campo instanceof RadioNodeList) return campo[0].closest('fieldset')?.querySelector('legend')?.textContent.trim() ?? '';
        if (campo.type === 'file') return campo.closest('.campo-foto')?.querySelector(':scope > p')?.textContent.trim() || 'Foto';
        const textos = campo.labels?.[0] && document.createTreeWalker(campo.labels[0], NodeFilter.SHOW_TEXT);
        while (textos?.nextNode()) {
            const texto = textos.currentNode.textContent.replace(/\(.*\)/, '').trim();
            if (texto) return texto;
        }
        return '';
    };
    // "Cambiaste “Teléfono”, “Ubicación” y 2 datos más"
    const resumen = nombres => {
        const titulos = [...new Set(nombres.map(tituloDe).filter(Boolean))].slice(0, 2).map(t => `“${t}”`);
        if (!titulos.length) return 'Hiciste cambios';
        const otros = nombres.length - titulos.length;
        return 'Cambiaste ' + titulos.join(otros ? ', ' : ' y ') + (otros ? ` y ${otros} ${otros === 1 ? 'dato' : 'datos'} más` : '');
    };

    document.addEventListener('click', e => {
        const enlace = e.target.closest('a[href]');
        if (!enlace || e.defaultPrevented || e.button || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || enlace.target === '_blank') return;
        const url = new URL(enlace.href);
        const mismaPagina = url.hash && url.pathname === location.pathname && url.search === location.search;
        const nombres = mismaPagina || !url.protocol.startsWith('http') ? [] : cambiados();
        if (!nombres.length) return;
        e.preventDefault();
        destino = enlace.href;
        salida.querySelector('p').textContent = resumen(nombres) + '. Todavía no está guardado: si salís ahora, se pierde.';
        salida.returnValue = 'no';
        salida.showModal();
    });
    salida.addEventListener('close', () => {
        if (salida.returnValue === 'salir') {
            saliendo = true;
            location.href = destino;
        } else if (salida.returnValue === 'guardar' && formCambios.reportValidity()) {
            sessionStorage.setItem('al-guardar', destino);
            formCambios.requestSubmit();
        }
    });
}

// Eligió "Guardar y salir": si se guardó sigue adonde iba, y si hubo un error se queda para corregirlo
const seguirA = sessionStorage.getItem('al-guardar');
sessionStorage.removeItem('al-guardar');
if (seguirA && !document.querySelector('.aviso-error')) {
    // Fuera del panel no hay quien muestre el aviso
    if (new URL(seguirA).pathname.includes('/admin/')) sessionStorage.setItem('guardado', '1');
    saliendo = true;
    location.replace(seguirA);
} else if (sessionStorage.getItem('guardado')) {
    sessionStorage.removeItem('guardado');
    notificar({ titulo: 'Guardado', texto: 'Tus cambios quedaron guardados.' });
}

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
// Una foto de celular pesa varios MB y en la página se vería igual: se achica acá, antes de subirla. Si algo falla, va la original
const LADO_MAXIMO = 2000;
const achicar = async archivo => {
    if (archivo.size <= 1024 * 1024) return archivo;
    const imagen = new Image();
    imagen.src = URL.createObjectURL(archivo);
    try {
        await imagen.decode();
        const escala = Math.min(1, LADO_MAXIMO / Math.max(imagen.naturalWidth, imagen.naturalHeight));
        const lienzo = document.createElement('canvas');
        lienzo.width = Math.round(imagen.naturalWidth * escala);
        lienzo.height = Math.round(imagen.naturalHeight * escala);
        const pincel = lienzo.getContext('2d');
        pincel.imageSmoothingQuality = 'high';
        pincel.drawImage(imagen, 0, 0, lienzo.width, lienzo.height);
        // WEBP conserva el fondo transparente de los PNG
        const tipo = archivo.type === 'image/jpeg' ? 'image/jpeg' : 'image/webp';
        const liviana = await new Promise(listo => lienzo.toBlob(listo, tipo, 0.88));
        return liviana?.type === tipo && liviana.size < archivo.size ? new File([liviana], archivo.name, { type: tipo }) : archivo;
    } catch {
        return archivo;
    } finally {
        URL.revokeObjectURL(imagen.src);
    }
};
document.querySelectorAll('.zona').forEach(zona => {
    const campo = zona.querySelector('input');
    const texto = zona.querySelector('[data-elegido]');
    const original = texto.textContent;
    const foto = (zona.closest('.campo-foto') || document.querySelector('.tarjeta'))?.querySelector('[data-foto]');
    const anterior = foto?.getAttribute('src');
    const mb = Number(zona.dataset.mb);
    let eleccion = 0;

    ['dragenter', 'dragover'].forEach(tipo => zona.addEventListener(tipo, () => zona.classList.add('encima')));
    ['dragleave', 'drop'].forEach(tipo => zona.addEventListener(tipo, () => zona.classList.remove('encima')));

    campo.addEventListener('change', async () => {
        const esta = ++eleccion;
        const archivos = [...campo.files];
        const mala = archivos.find(a => !['image/jpeg', 'image/png', 'image/webp'].includes(a.type) || a.size > mb * 1024 * 1024);
        zona.classList.toggle('mal', !!mala);
        if (mala) {
            texto.textContent = `${mala.name}: ${mala.size > mb * 1024 * 1024 ? `pesa más de ${mb} MB` : 'no es JPG, PNG ni WEBP'}. Elegí otra.`;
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

        if (mala || !archivos.some(a => a.size > 1024 * 1024)) return;
        const listo = texto.textContent;
        const guardar = [...campo.form.querySelectorAll('button[type=submit]')].filter(b => !b.disabled);
        texto.textContent = archivos.length === 1 ? 'Preparando la foto…' : 'Preparando las fotos…';
        guardar.forEach(b => { b.disabled = true; });
        const livianas = new DataTransfer();
        for (const archivo of archivos) livianas.items.add(await achicar(archivo));
        guardar.forEach(b => { b.disabled = false; });
        // Mientras tanto eligió otra: vale la última
        if (esta !== eleccion) return;
        campo.files = livianas.files;
        texto.textContent = listo;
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
    const puntos = numero => String(numero).replace(/\B(?=(\d{3})+$)/g, '.');
    const rebaja = document.querySelector('[data-rebaja]');
    const dibujar = () => {
        const original = monto();
        const pide = Number(form.descuento.value);
        const descuento = original && Number.isInteger(pide) && pide >= 1 && pide <= Number(form.descuento.max) ? pide : 0;
        // La misma cuenta que Catalogo::conDescuento()
        const precio = descuento ? puntos(Math.max(1, Math.floor(Number(original.replace(/\./g, '')) * (100 - descuento) / 100))) : original;
        const stock = form.stock.value.trim();
        const tienda = !!precio || form.precio.required;
        const agotado = tienda && stock !== '' && Number(stock) === 0;
        poner('etiqueta', form.categoria_id.selectedOptions[0]?.dataset.etiqueta || '');
        poner('titulo', form.titulo.value.trim() || 'Título en la tarjeta');
        poner('antes', descuento ? 'Gs. ' + original : '');
        poner('descuento', descuento ? descuento + ' % de descuento' : '');
        rebaja.textContent = descuento ? 'El cliente paga Gs. ' + precio + '.' : rebaja.dataset.vacio;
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
