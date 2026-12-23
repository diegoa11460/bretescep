document.addEventListener('DOMContentLoaded', function () {

    // ================================================================
    // ===== CARRITO DE CONSULTAS
    // ================================================================
    let carrito = [];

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
    const carritoWaBtn     = document.getElementById('carrito-wa-btn');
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
        }

        function cerrarCarrito() {
            carritoPanel.classList.remove('open');
            carritoOverlayEl.classList.remove('open');
            document.body.style.overflow = '';
        }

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

        function agregarProducto(nombre, categoria, btn) {
            const existente = carrito.find(function (i) { return i.nombre === nombre; });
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
            const total = carrito.reduce(function (s, i) { return s + i.cantidad; }, 0);
            if (carritoBadge) carritoBadge.textContent = total;

            if (carrito.length === 0) {
                carritoItemsEl.innerHTML = '';
                carritoItemsEl.appendChild(carritoVacioEl);
                carritoVacioEl.style.display = 'block';
                carritoFooterEl.style.display = 'none';
                return;
            }

            carritoVacioEl.style.display = 'none';
            carritoFooterEl.style.display = 'block';
            carritoTotalEl.textContent = total;

            carritoItemsEl.innerHTML = '';
            carrito.forEach(function (item, index) {
                const div = document.createElement('div');
                div.className = 'carrito-item';
                div.innerHTML =
                    '<div class="carrito-item-icon"><i class="fas fa-box"></i></div>' +
                    '<div class="carrito-item-info">' +
                        '<strong>' + escapar(item.nombre) + '</strong>' +
                        '<span>' + escapar(item.categoria) + '</span>' +
                    '</div>' +
                    '<div class="carrito-item-qty">' +
                        '<button onclick="window._cMenos(' + index + ')">−</button>' +
                        '<span>' + item.cantidad + '</span>' +
                        '<button onclick="window._cMas(' + index + ')">+</button>' +
                    '</div>' +
                    '<button class="carrito-item-eliminar" onclick="window._cEliminar(' + index + ')">' +
                        '<i class="fas fa-trash"></i>' +
                    '</button>';
                carritoItemsEl.appendChild(div);
            });

            let msg = 'Hola! Quiero consultar sobre los siguientes productos:%0A%0A';
            carrito.forEach(function (item) {
                msg += '• ' + encodeURIComponent(item.nombre) + ' x' + item.cantidad + '%0A';
            });
            msg += '%0APor favor envíenme información y precios. Gracias!';
            if (carritoWaBtn) carritoWaBtn.href = 'https://wa.me/' + carritoPanel.dataset.whatsapp + '?text=' + msg;
        }

        window._cMas = function (i) {
            carrito[i].cantidad++;
            renderCarrito();
        };
        window._cMenos = function (i) {
            carrito[i].cantidad--;
            if (carrito[i].cantidad <= 0) carrito.splice(i, 1);
            renderCarrito();
        };
        window._cEliminar = function (i) {
            carrito.splice(i, 1);
            renderCarrito();
        };

        if (carritoLimpiar) {
            carritoLimpiar.addEventListener('click', function () {
                carrito = [];
                renderCarrito();
            });
        }

        function animarBadge() {
            if (!carritoBadge) return;
            carritoBadge.classList.remove('pop');
            void carritoBadge.offsetWidth;
            carritoBadge.classList.add('pop');
        }

    }

});
