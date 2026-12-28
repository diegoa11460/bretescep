document.addEventListener('DOMContentLoaded', function () {

    // ================================================================
    // ===== CARRITO DE LA TIENDA
    // ================================================================
    // Se guarda en el navegador para que no se pierda al cambiar de página. Se vacía al confirmar el pedido y al cerrar sesión (login.js)
    if (document.querySelector('[data-vaciar-carrito]')) {
        try { localStorage.removeItem('carrito'); } catch (e) { /* sin almacenamiento */ }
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
            carritoCerrar.focus();
        }

        function cerrarCarrito() {
            carritoPanel.classList.remove('open');
            carritoOverlayEl.classList.remove('open');
            document.body.style.overflow = '';
            if (carritoBtn) carritoBtn.focus();
            if (enCompra && carrito.length && JSON.stringify(carrito) !== resumen) carritoProductos.form.submit();
        }

        // Quedó vacío: también se descarta la compra que estaba a medio confirmar
        function descartarCompra() {
            if (!('pendiente' in carritoPanel.dataset)) return;
            delete carritoPanel.dataset.pendiente;
            fetch('comprar.php', { method: 'POST', body: new URLSearchParams({ productos: '[]' }), keepalive: true }).finally(function () {
                if (enCompra) location.replace('tienda.php');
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
            renderCarrito();
            animarBadge();
            const cuantos = carrito.find(function (i) { return i.nombre === nombre; }).cantidad;
            notificar({ titulo: 'Agregado al carrito', texto: nombre + (cuantos > 1 ? ' · ' + cuantos + ' unidades' : ''), boton: 'Ver carrito', alTocar: abrirCarrito });
        }

        function renderCarrito() {
            guardarCarrito();
            const total = carrito.reduce(function (s, i) { return s + i.cantidad; }, 0);
            if (carritoBadge) carritoBadge.textContent = total;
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
                const div = document.createElement('div');
                div.className = 'carrito-item';
                div.dataset.indice = index;
                div.innerHTML =
                    '<div class="carrito-item-icon"><i class="fas fa-box"></i></div>' +
                    '<div class="carrito-item-info">' +
                        '<strong>' + escapar(item.nombre) + '</strong>' +
                        '<span>' + guaranies(precioDe(item) * item.cantidad) + (lleno ? ' · No hay más' : '') + '</span>' +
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
            avisoEl.textContent = avisos.join(' ');
            avisoEl.hidden = avisos.length === 0;
            renderCarrito();
        }

        // Cambió en otra pestaña, o volvió con "Atrás" a una página ya abierta: vale lo último guardado
        function ponerseAlDia() {
            carrito = leerCarrito().filter(function (i) { return precios && precioDe(i) !== null; });
            if (precios) renderCarrito();
        }
        window.addEventListener('storage', function (e) { if (e.key === 'carrito' || e.key === null) ponerseAlDia(); });
        window.addEventListener('pageshow', function (e) { if (e.persisted) ponerseAlDia(); });

        // Vuelve de iniciar sesión para comprar
        if (location.hash === '#mi-pedido') {
            history.replaceState(null, '', location.pathname + location.search);
            if (carrito.length) abrirCarrito();
        }

    }

});
