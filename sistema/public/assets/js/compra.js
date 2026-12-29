// Finalizar compra: un toque doble no hace dos pedidos
const compra = document.getElementById('compra');
if (compra) {
    const confirmar = compra.querySelector('[type=submit]');
    compra.addEventListener('submit', () => { confirmar.disabled = true; });
    addEventListener('pageshow', () => { confirmar.disabled = false; });
}

// Finalizar compra: adónde se entrega. El mapa se carga recién si la persona lo abre
const zonaMapa = document.querySelector('.compra-mapa');
if (zonaMapa) {
    const LEAFLET = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min';
    const campos  = compra.elements;
    const lienzo  = zonaMapa.querySelector('.compra-mapa-lienzo');
    const estado  = zonaMapa.querySelector('.compra-mapa-estado');
    const boton   = nombre => zonaMapa.querySelector(`[data-mapa="${nombre}"]`);
    let mapa = null, marca = null, cargando = null;
    zonaMapa.hidden = false;

    function cargar() {
        return cargando ??= new Promise(function (listo, falla) {
            const estilo = Object.assign(document.createElement('link'), { rel: 'stylesheet', href: LEAFLET + '.css', crossOrigin: 'anonymous', integrity: 'sha512-h9FcoyWjHcOcmEVkxOfTLnmZFWIH0iZhZT1H2TbOq55xssQGEJHEaIm+PgoUaZbRvQTNTluNOEfb1ZRy6D3BOw==' });
            const codigo = Object.assign(document.createElement('script'), { src: LEAFLET + '.js', crossOrigin: 'anonymous', integrity: 'sha512-puJW3E/qXDqYp9IfhAI54BJEaWIfloJ7JWs7OeD5i6ruC9JZL1gERT1wjtwXFlh7CjE7ZJ+/vcRZRkIYIb6p4g==' });
            codigo.onload = listo;
            codigo.onerror = () => { cargando = null; falla(); };
            document.head.append(estilo, codigo);
        });
    }

    function abrir() {
        lienzo.hidden = false;
        boton('abrir').hidden = true;
        return cargar().then(function () {
            if (mapa) return;
            mapa = L.map(lienzo).setView([-23.6, -58.2], 6); // todo Paraguay
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>' }).addTo(mapa);
            mapa.on('click', e => marcar(e.latlng.lat, e.latlng.lng));
            if (campos.latitud.value) marcar(Number(campos.latitud.value), Number(campos.longitud.value), 13);
            else estado.textContent = 'Acercá el mapa y tocá el lugar de la entrega.';
        }).catch(function () {
            lienzo.hidden = true;
            boton('abrir').hidden = false;
            estado.textContent = 'No se pudo cargar el mapa. Podés seguir con la compra igual.';
        });
    }

    function marcar(latitud, longitud, acercar) {
        campos.latitud.value  = latitud.toFixed(6);
        campos.longitud.value = longitud.toFixed(6);
        boton('quitar').hidden = false;
        estado.textContent = 'Lugar marcado. Podés mover el punto si no quedó justo.';
        if (!mapa) return;
        if (marca) marca.setLatLng([latitud, longitud]);
        else {
            marca = L.marker([latitud, longitud], { draggable: true, icon: L.divIcon({ className: 'compra-marca', html: '<i class="fas fa-map-marker-alt"></i>', iconSize: [36, 36], iconAnchor: [18, 34] }) }).addTo(mapa);
            marca.on('dragend', () => { const p = marca.getLatLng(); marcar(p.lat, p.lng); });
        }
        if (acercar) mapa.setView([latitud, longitud], acercar);
    }

    boton('abrir').addEventListener('click', abrir);
    boton('quitar').addEventListener('click', function () {
        campos.latitud.value = campos.longitud.value = '';
        if (marca) { marca.remove(); marca = null; }
        this.hidden = true;
        estado.textContent = '';
    });
    // El navegador solo da la ubicación en páginas seguras (https o localhost)
    if (!navigator.geolocation || !isSecureContext) boton('aca').hidden = true;
    boton('aca').addEventListener('click', function () {
        estado.textContent = 'Buscando tu ubicación…';
        navigator.geolocation.getCurrentPosition(
            p => abrir().then(() => marcar(p.coords.latitude, p.coords.longitude, 15)),
            () => abrir().then(() => { if (mapa) estado.textContent = 'No pudimos ver tu ubicación. Marcá el lugar en el mapa.'; }),
            { enableHighAccuracy: true, timeout: 15000 }
        );
    });
    if (campos.latitud.value) abrir();
}

// Página de pago: copiar los datos de la cuenta y mostrar qué archivo se eligió
document.querySelectorAll('[data-copiar]').forEach(function (boton) {
    if (!navigator.clipboard) { boton.hidden = true; return; }
    boton.addEventListener('click', function () {
        navigator.clipboard.writeText(boton.dataset.copiar).then(function () {
            boton.textContent = 'Copiado';
            setTimeout(() => { boton.textContent = 'Copiar'; }, 1600);
        });
    });
});
document.querySelectorAll('.pago-subir input[type=file]').forEach(function (campo) {
    const texto = campo.closest('label').querySelector('span');
    const original = texto.textContent;
    const mb = Number(campo.closest('label').dataset.mb);
    campo.addEventListener('change', function () {
        const archivo = campo.files[0];
        const pesado  = archivo && archivo.size > mb * 1024 * 1024;
        campo.setCustomValidity(pesado ? 'El comprobante no puede pesar más de ' + mb + ' MB.' : '');
        texto.textContent = pesado ? 'Ese archivo pesa más de ' + mb + ' MB. Elegí otro.' : archivo ? archivo.name : original;
    });
});
