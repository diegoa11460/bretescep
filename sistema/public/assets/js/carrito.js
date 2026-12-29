document.addEventListener('DOMContentLoaded', function () {

    // ================================================================
    // ===== CARRITO DE LA TIENDA
    // ================================================================
    // Se guarda en el navegador para que no se pierda al cambiar de página. Se vacía al confirmar el pedido y al cerrar sesión (login.js)
    if (document.querySelector('[data-vaciar-carrito]')) {
        try { localStorage.removeItem('carrito'); localStorage.removeItem('carrito-aviso'); } catch (e) { /* sin almacenamiento */ }
    }
    let carrito = leerCarrito();

    function leerCarrito() {
        try {
            const datos = JSON.parse(localStorage.getItem('carrito'));
            return Array.isArray(datos) ? datos.filter(function (i) {
                return i && typeof i.nombre === 'string' && Number.isInteger(i.cantidad) && i.cantidad > 0;
            }) : [];
        } catch (e) {
            return [];
        }
    }

    function guardarCarrito() {
        try { localStorage.setItem('carrito', JSON.stringify(carrito)); } catch (e) { /* sin almacenamiento */ }
    }

    // Qué cambió en el carrito mientras la persona no estaba. Queda guardado hasta que lo vea, aunque pase a otra página
    function avisoPendiente(texto) {
        try {
            if (texto) localStorage.setItem('carrito-aviso', texto);
            else if (texto === '') localStorage.removeItem('carrito-aviso');
            return localStorage.getItem('carrito-aviso') || '';
        } catch (e) {
            return texto || '';
        }
    }

    // Los nombres se cargan desde el panel: se muestran siempre como texto
    function escapar(texto) {
        const div = document.createElement('div');
        div.textContent = texto;
        return div.innerHTML;
    }

    const carritoPanel     = document.getElementById('carrito-panel');
    const carritoOverlayEl = document.getElementById('carrito-overlay');
    const carritoCerrar    = document.getElementById('carrito-cerrar');
    const carritoItemsEl   = document.getElementById('carrito-items');
    const carritoVacioEl   = document.getElementById('carrito-vacio');
    const carritoFooterEl  = document.getElementById('carrito-footer');
    const carritoTotalEl   = document.getElementById('carrito-total-num');
    const carritoLimpiar   = document.getElementById('carrito-limpiar');
    const carritoBadge     = document.querySelector('.carrito-badge');
    const carritoProductos = document.getElementById('carrito-productos');
    const carritoBtn       = document.querySelector('.carrito-btn');

    if (carritoPanel) {

        if (carritoBtn) {
            carritoBtn.addEventListener('click', function (e) {
                e.preventDefault();
                abrirCarrito();
            });
        }

        // En "Finalizar compra", el resumen tiene que coincidir siempre con el carrito
        const enCompra = document.getElementById('compra');
        let resumen = null;

        function abrirCarrito() {
            resumen = JSON.stringify(carrito);
            carritoPanel.classList.add('open');
            carritoOverlayEl.classList.add('open');
            document.body.style.overflow = 'hidden';
            avisoPendiente(''); // ya lo está viendo: sigue a la vista hasta que cierre, pero no se repite en otra página
            carritoCerrar.focus();
        }

        function cerrarCarrito() {
            carritoPanel.classList.remove('open');
            carritoOverlayEl.classList.remove('open');
            document.body.style.overflow = '';
            mostrarAviso('');
            if (carritoBtn) carritoBtn.focus();
            if (enCompra && carrito.length && JSON.stringify(carrito) !== resumen) carritoProductos.form.submit();
        }

        // Quedó vacío: también se descarta la compra que estaba a medio confirmar
        function descartarCompra(seguirEn) {
            if (!('pendiente' in carritoPanel.dataset)) return;
            delete carritoPanel.dataset.pendiente;
            fetch('comprar', { method: 'POST', body: new URLSearchParams({ productos: '[]' }), keepalive: true }).finally(function () {
                if (enCompra) location.replace(seguirEn || 'tienda');
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && carritoPanel.classList.contains('open')) cerrarCarrito();
        });

        if (carritoCerrar) carritoCerrar.addEventListener('click', cerrarCarrito);
        if (carritoOverlayEl) {
            carritoOverlayEl.addEventListener('click', function (e) {
                if (e.target === carritoOverlayEl) cerrarCarrito();
            });
        }

        document.querySelectorAll('.btn-agregar').forEach(function (btn) {
            btn.addEventListener('click', function () {
                agregarProducto(
                    this.getAttribute('data-producto'),
                    this.getAttribute('data-categoria'),
                    this
                );
            });
        });

        // Página de un producto: cuántas unidades quiere. En las tarjetas de la Tienda es siempre una
        const elegir = document.querySelector('.producto-cantidad');
        const campoCantidad = elegir && elegir.querySelector('input');

        function cantidadElegida() {
            return campoCantidad ? Number(campoCantidad.value) : 1;
        }

        if (elegir) {
            const botones = elegir.querySelectorAll('button');
            const ajustar = function (cantidad) {
                const tope = Number(campoCantidad.max);
                campoCantidad.value = Math.min(Math.max(Math.round(cantidad) || 1, 1), tope);
                botones[0].disabled = cantidadElegida() <= 1;
                botones[1].disabled = cantidadElegida() >= tope;
            };
            botones[0].addEventListener('click', function () { ajustar(cantidadElegida() - 1); });
            botones[1].addEventListener('click', function () { ajustar(cantidadElegida() + 1); });
            campoCantidad.addEventListener('change', function () { ajustar(cantidadElegida()); });
            ajustar(1);

            // "Comprar ahora" deja en el carrito justo la cantidad elegida, aunque se toque más de una vez
            const comprar = document.querySelector('.btn-comprar');
            comprar.addEventListener('click', function () {
                const existente = carrito.find(function (i) { return i.nombre === comprar.dataset.producto; });
                if (existente) existente.cantidad = cantidadElegida();
                else carrito.push({ nombre: comprar.dataset.producto, categoria: comprar.dataset.categoria, cantidad: cantidadElegida() });
                renderCarrito();
                abrirCarrito();
            });
        }

        // Los precios vienen de la base en cada página, no de lo guardado en el navegador
        const precios = JSON.parse(carritoPanel.dataset.precios);
        const stock = JSON.parse(carritoPanel.dataset.stock);
        const totalEl = document.getElementById('carrito-total');
        const avisoEl = document.getElementById('carrito-aviso');

        // Sin texto muestra el que esté pendiente; con '' lo da por visto
        function mostrarAviso(texto) {
            avisoEl.textContent = avisoPendiente(texto);
            avisoEl.hidden = !avisoEl.textContent;
        }

        function precioDe(item) {
            return Object.prototype.hasOwnProperty.call(precios, item.nombre) ? precios[item.nombre] : null;
        }

        // Cuántas unidades se pueden pedir. Sin control de stock no hay límite
        function maximo(nombre) {
            const quedan = Object.prototype.hasOwnProperty.call(stock, nombre) ? stock[nombre] : null;
            return quedan === null ? Infinity : quedan;
        }

        function guaranies(monto) {
            return 'Gs. ' + String(monto).replace(/\B(?=(\d{3})+$)/g, '.');
        }

        function agregarProducto(nombre, categoria, btn) {
            btn.dataset.texto = btn.dataset.texto || btn.innerHTML;
            const existente = carrito.find(function (i) { return i.nombre === nombre; });
            if (existente && existente.cantidad >= maximo(nombre)) {
                notificar({ titulo: 'No hay más unidades', texto: 'Ya tenés en el carrito todas las de ' + nombre + '.', icono: 'fa-exclamation', boton: 'Ver carrito', alTocar: abrirCarrito });
                btn.textContent = 'No hay más';
                setTimeout(function () { btn.innerHTML = btn.dataset.texto; }, 1400);
                return;
            }
            if (existente) {
                existente.cantidad = Math.min(existente.cantidad + cantidadElegida(), maximo(nombre));
            } else {
                carrito.push({ nombre: nombre, categoria: categoria, cantidad: cantidadElegida() });
            }
            btn.classList.add('agregado');
            btn.innerHTML = '<i class="fas fa-check"></i> Agregado!';
            setTimeout(function () {
                btn.classList.remove('agregado');
                btn.innerHTML = btn.dataset.texto;
            }, 1400);
            const cuantos = carrito.find(function (i) { return i.nombre === nombre; }).cantidad;
            const llego = function () {
                pintarBadge();
                animarBadge();
                notificar({ titulo: 'Agregado al carrito', texto: nombre + (cuantos > 1 ? ' · ' + cuantos + ' unidades' : ''), boton: 'Ver carrito', alTocar: abrirCarrito });
            };
            // En el carrito ya está guardado. El número y el aviso esperan a que llegue la foto
            const tarda = volarAlCarrito(btn);
            if (tarda) enCamino++;
            renderCarrito();
            if (!tarda) return llego();
            setTimeout(function () { enCamino--; llego(); }, tarda);
        }

        // La foto del producto viaja hasta el carrito del menú. Devuelve cuántos milisegundos tarda, o 0 si no hay animación
        let enCamino = 0;
        function volarAlCarrito(btn) {
            const icono = carritoBtn && carritoBtn.querySelector('i');
            if (!icono || !icono.animate || matchMedia('(prefers-reduced-motion: reduce)').matches) return 0;
            const centro = function (el) {
                const r = el.getBoundingClientRect();
                return { x: r.left + r.width / 2, y: r.top + r.height / 2 };
            };
            const hasta = centro(icono);
            if (hasta.x <= 0 || hasta.y <= 0) return 0;

            // Si la foto no está a la vista (en el celular queda arriba), sale desde el botón
            const foto = (btn.closest('.catalogo-card') || document).querySelector('.catalogo-card > img, .producto-foto img');
            const menu = carritoBtn.closest('header').getBoundingClientRect().bottom;
            const enFoto = foto && centro(foto);
            const desde = enFoto && enFoto.y > menu && enFoto.y < innerHeight ? enFoto : centro(btn);

            // Cada eje va en su propio elemento y con su propio ritmo: así el camino sale curvo
            const caja = document.createElement('div');
            caja.className = 'vuela-al-carrito';
            caja.setAttribute('aria-hidden', 'true');
            caja.innerHTML = '<div></div>';
            const cosa = document.createElement(foto ? 'img' : 'i');
            if (foto) { cosa.src = foto.currentSrc || foto.src; cosa.alt = ''; }
            else cosa.className = 'fas fa-box';
            caja.firstChild.appendChild(cosa);
            caja.style.left = desde.x + 'px';
            caja.style.top = desde.y + 'px';
            document.body.appendChild(caja);

            const tarda = 650;
            const suave = 'cubic-bezier(0.65, 0, 0.35, 1)';
            const mover = function (el, cuadros, curva) { el.animate(cuadros, { duration: tarda, easing: curva, fill: 'forwards' }); };
            mover(caja, [{ transform: 'none' }, { transform: 'translateX(' + (hasta.x - desde.x) + 'px)' }], 'cubic-bezier(0.39, 0.575, 0.565, 1)');
            mover(caja.firstChild, [{ transform: 'none' }, { transform: 'translateY(' + (hasta.y - desde.y) + 'px)' }], suave);
            mover(cosa, [{ transform: 'scale(1)' }, { transform: 'scale(0.2)' }], suave);
            mover(cosa, [{ opacity: 0 }, { opacity: 1, offset: 0.12 }, { opacity: 1, offset: 0.85 }, { opacity: 0 }], 'linear');

            setTimeout(function () {
                caja.remove();
                icono.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.25)', offset: 0.35 }, { transform: 'scale(1)' }], { duration: 280, easing: 'cubic-bezier(0.23, 1, 0.32, 1)' });
            }, tarda);
            return tarda;
        }

        function cuantosHay() {
            return carrito.reduce(function (s, i) { return s + i.cantidad; }, 0);
        }

        function pintarBadge() {
            if (carritoBadge) carritoBadge.textContent = cuantosHay();
        }

        function renderCarrito() {
            guardarCarrito();
            dibujarCarrito();
        }

        function dibujarCarrito() {
            const total = cuantosHay();
            if (!enCamino) pintarBadge();
            carritoTotalEl.textContent = total ? total + (total === 1 ? ' producto' : ' productos') : '';
            // Sin sesión iniciada no hay formulario: en su lugar está el botón para entrar
            if (carritoProductos) carritoProductos.value = JSON.stringify(carrito);

            if (carrito.length === 0) {
                carritoItemsEl.innerHTML = '';
                carritoItemsEl.appendChild(carritoVacioEl);
                carritoVacioEl.style.display = 'block';
                carritoFooterEl.style.display = 'none';
                return;
            }

            carritoVacioEl.style.display = 'none';
            carritoFooterEl.style.display = 'block';

            carritoItemsEl.innerHTML = '';
            carrito.forEach(function (item, index) {
                const lleno = item.cantidad >= maximo(item.nombre);
                // Lo agregó en otra pestaña y esta es de antes de que existiera
                const precio = precioDe(item) === null ? 'Actualizá la página para ver el precio' : guaranies(precioDe(item) * item.cantidad);
                const div = document.createElement('div');
                div.className = 'carrito-item';
                div.dataset.indice = index;
                div.innerHTML =
                    '<div class="carrito-item-icon"><i class="fas fa-box"></i></div>' +
                    '<div class="carrito-item-info">' +
                        '<strong>' + escapar(item.nombre) + '</strong>' +
                        '<span>' + precio + (lleno ? ' · No hay más' : '') + '</span>' +
                    '</div>' +
                    '<div class="carrito-item-qty">' +
                        '<button type="button" data-accion="menos" aria-label="Quitar uno">−</button>' +
                        '<span>' + item.cantidad + '</span>' +
                        '<button type="button" data-accion="mas" aria-label="Agregar uno"' + (lleno ? ' disabled' : '') + '>+</button>' +
                    '</div>' +
                    '<button type="button" class="carrito-item-eliminar" data-accion="eliminar" aria-label="Eliminar producto">' +
                        '<i class="fas fa-trash"></i>' +
                    '</button>';
                carritoItemsEl.appendChild(div);
            });

            const monto = carrito.reduce(function (s, i) { return s + precioDe(i) * i.cantidad; }, 0);
            totalEl.querySelector('strong').textContent = guaranies(monto);
        }

        // La lista se dibuja de nuevo: el foco vuelve al mismo botón para seguir con el teclado
        function enfocar(i, boton) {
            const fila = carritoItemsEl.querySelectorAll('.carrito-item')[i];
            (fila ? fila.querySelectorAll('button')[boton] : carritoCerrar).focus();
        }

        const acciones = {
            mas: function (i) {
                carrito[i].cantidad++;
                renderCarrito();
                enfocar(i, carrito[i].cantidad >= maximo(carrito[i].nombre) ? 0 : 1);
            },
            menos: function (i) {
                carrito[i].cantidad--;
                if (carrito[i].cantidad <= 0) carrito.splice(i, 1);
                renderCarrito();
                enfocar(i, 0);
                if (!carrito.length) descartarCompra();
            },
            eliminar: function (i) {
                carrito.splice(i, 1);
                renderCarrito();
                enfocar(i, 2);
                if (!carrito.length) descartarCompra();
            }
        };
        carritoItemsEl.addEventListener('click', function (e) {
            const boton = e.target.closest('[data-accion]');
            if (boton) acciones[boton.dataset.accion](Number(boton.closest('.carrito-item').dataset.indice));
        });

        if (carritoLimpiar) {
            carritoLimpiar.addEventListener('click', function () {
                carrito = [];
                renderCarrito();
                carritoCerrar.focus();
                descartarCompra();
            });
        }

        // Mis pedidos: vuelve a cargar los productos de un pedido anterior
        document.querySelectorAll('.btn-repetir').forEach(function (btn) {
            btn.addEventListener('click', function () {
                JSON.parse(btn.dataset.productos).forEach(function (p) {
                    const existente = carrito.find(function (i) { return i.nombre === p.nombre; });
                    const cantidad = Math.min(p.cantidad, maximo(p.nombre));
                    if (existente) existente.cantidad = cantidad;
                    else if (cantidad > 0) carrito.push({ nombre: p.nombre, cantidad: cantidad });
                });
                renderCarrito();
                abrirCarrito();
            });
        });

        function animarBadge() {
            if (!carritoBadge) return;
            carritoBadge.classList.remove('pop');
            void carritoBadge.offsetWidth;
            carritoBadge.classList.add('pop');
        }

        // La sesión venció al comprar: el pedido vuelve a como estaba
        if (carritoPanel.dataset.recuperar) {
            carrito = JSON.parse(carritoPanel.dataset.recuperar);
            guardarCarrito();
        }

        // Saca lo que ya no está en la tienda. Si no hay ningún precio (la base no responde) no se toca lo guardado
        if (precios) {
            const avisos = [];
            carrito = carrito.filter(function (i) {
                const quedan = maximo(i.nombre);
                if (precioDe(i) === null) {
                    avisos.push(i.nombre + ' ya no está en la tienda. Lo sacamos de tu carrito.');
                    return false;
                }
                if (quedan === 0) {
                    avisos.push('Se terminó el stock de ' + i.nombre + '. Lo sacamos de tu carrito.');
                    return false;
                }
                if (i.cantidad > quedan) {
                    avisos.push('De ' + i.nombre + (quedan === 1 ? ' queda 1 unidad.' : ' quedan ' + quedan + ' unidades.'));
                    i.cantidad = quedan;
                }
                return true;
            });
            mostrarAviso(avisos.length ? avisos.join(' ') : undefined);
            renderCarrito();

            if (avisos.length && enCompra) {
                // El resumen ya no vale: se arma de nuevo con lo que queda o, si no quedó nada, vuelve a la Tienda
                if (carrito.length) carritoProductos.form.submit();
                else descartarCompra('tienda#mi-pedido');
            } else if (location.hash !== '#mi-pedido' && (avisos.length || (enCompra && avisoPendiente()))) {
                const texto = avisos.length > 1 ? 'Cambiaron ' + avisos.length + ' productos de los que habías elegido.' : avisoPendiente();
                notificar({ titulo: 'Tu carrito cambió', texto: texto, icono: 'fa-exclamation', boton: 'Ver carrito', alTocar: abrirCarrito });
            }
        }

        // Cambió en otra pestaña, o volvió con "Atrás" a una página ya abierta: vale lo último guardado. Solo lo muestra:
        // esta página puede ser vieja, y si guardara borraría de las dos lo que todavía no conoce
        function ponerseAlDia() {
            carrito = leerCarrito();
            if (precios) dibujarCarrito();
        }
        window.addEventListener('storage', function (e) { if (e.key === 'carrito' || e.key === null) ponerseAlDia(); });
        window.addEventListener('pageshow', function (e) { if (e.persisted) ponerseAlDia(); });

        // Vuelve de iniciar sesión para comprar
        if (location.hash === '#mi-pedido') {
            history.replaceState(null, '', location.pathname + location.search);
            if (carrito.length || avisoPendiente()) abrirCarrito();
        }

    }

});
