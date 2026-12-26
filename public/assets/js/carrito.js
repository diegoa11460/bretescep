document.addEventListener('DOMContentLoaded', function () {

    // ================================================================
    // ===== CARRITO DE LA TIENDA
    // ================================================================
    // Se guarda en el navegador para que no se pierda al cambiar de página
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

        function abrirCarrito() {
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
            const existente = carrito.find(function (i) { return i.nombre === nombre; });
            if (existente && existente.cantidad >= maximo(nombre)) {
                btn.textContent = 'No hay más';
                setTimeout(function () { btn.innerHTML = '<i class="fas fa-cart-plus"></i> Agregar'; }, 1400);
                return;
            }
            if (existente) {
                existente.cantidad++;
            } else {
                carrito.push({ nombre: nombre, categoria: categoria, cantidad: 1 });
            }
            btn.classList.add('agregado');
            btn.innerHTML = '<i class="fas fa-check"></i> Agregado!';
            setTimeout(function () {
                btn.classList.remove('agregado');
                btn.innerHTML = '<i class="fas fa-cart-plus"></i> Agregar';
            }, 1400);
            renderCarrito();
            animarBadge();
        }

        function renderCarrito() {
            guardarCarrito();
            const total = carrito.reduce(function (s, i) { return s + i.cantidad; }, 0);
            if (carritoBadge) carritoBadge.textContent = total;
            carritoTotalEl.textContent = total ? total + (total === 1 ? ' producto' : ' productos') : '';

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
                div.innerHTML =
                    '<div class="carrito-item-icon"><i class="fas fa-box"></i></div>' +
                    '<div class="carrito-item-info">' +
                        '<strong>' + escapar(item.nombre) + '</strong>' +
                        '<span>' + guaranies(precioDe(item) * item.cantidad) + (lleno ? ' · No hay más' : '') + '</span>' +
                    '</div>' +
                    '<div class="carrito-item-qty">' +
                        '<button onclick="window._cMenos(' + index + ')" aria-label="Quitar uno">−</button>' +
                        '<span>' + item.cantidad + '</span>' +
                        '<button onclick="window._cMas(' + index + ')" aria-label="Agregar uno"' + (lleno ? ' disabled' : '') + '>+</button>' +
                    '</div>' +
                    '<button class="carrito-item-eliminar" onclick="window._cEliminar(' + index + ')" aria-label="Eliminar producto">' +
                        '<i class="fas fa-trash"></i>' +
                    '</button>';
                carritoItemsEl.appendChild(div);
            });

            carritoProductos.value = JSON.stringify(carrito);

            const monto = carrito.reduce(function (s, i) { return s + precioDe(i) * i.cantidad; }, 0);
            totalEl.querySelector('strong').textContent = guaranies(monto);
        }

        // WhatsApp se abre en otra pestaña: acá queda el comprobante
        document.querySelector('.carrito-form').addEventListener('submit', function () {
            document.getElementById('carrito-comprobante').hidden = false;
            // Lo comprado no vuelve a aparecer en el carrito al abrir otra página
            try { localStorage.removeItem('carrito'); } catch (e) { /* sin almacenamiento */ }
        });

        // La lista se dibuja de nuevo: el foco vuelve al mismo botón para seguir con el teclado
        function enfocar(i, boton) {
            const fila = carritoItemsEl.querySelectorAll('.carrito-item')[i];
            (fila ? fila.querySelectorAll('button')[boton] : carritoCerrar).focus();
        }

        window._cMas = function (i) {
            carrito[i].cantidad++;
            renderCarrito();
            enfocar(i, carrito[i].cantidad >= maximo(carrito[i].nombre) ? 0 : 1);
        };
        window._cMenos = function (i) {
            carrito[i].cantidad--;
            if (carrito[i].cantidad <= 0) carrito.splice(i, 1);
            renderCarrito();
            enfocar(i, 0);
        };
        window._cEliminar = function (i) {
            carrito.splice(i, 1);
            renderCarrito();
            enfocar(i, 2);
        };

        if (carritoLimpiar) {
            carritoLimpiar.addEventListener('click', function () {
                carrito = [];
                renderCarrito();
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

        // Saca lo que ya no está en la tienda. Si no hay ningún precio (la base no responde) no se toca lo guardado
        if (precios) {
            const avisos = [];
            carrito = carrito.filter(function (i) {
                const quedan = maximo(i.nombre);
                if (precioDe(i) === null) return false;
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

    }

});
