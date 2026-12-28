document.addEventListener('DOMContentLoaded', function () {

    // ---- Botón de imprimir ----
    document.querySelector('[data-imprimir]')?.addEventListener('click', () => window.print());

    // ---- Menú hamburguesa drawer lateral ----
    const hamburger  = document.getElementById('hamburger');
    const navLinks   = document.getElementById('nav-links');
    const navOverlay = document.getElementById('nav-overlay');

    function openMenu() {
        hamburger.classList.add('active');
        navLinks.classList.add('open');
        navOverlay.classList.add('open');
        hamburger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        document.getElementById('drawer-cerrar').focus();
    }

    function closeMenu() {
        hamburger.classList.remove('active');
        navLinks.classList.remove('open');
        navOverlay.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', function () {
            navLinks.classList.contains('open') ? closeMenu() : openMenu();
        });
        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });
        if (navOverlay) navOverlay.addEventListener('click', closeMenu);

        // ---- X para cerrar el drawer ----
        const drawerCerrar = document.getElementById('drawer-cerrar');
        if (drawerCerrar) {
            drawerCerrar.addEventListener('click', closeMenu);
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && navLinks.classList.contains('open')) {
                closeMenu();
                hamburger.focus();
            }
        });
    }

    // ---- Header sombra al scroll ----
    const header = document.getElementById('main-header');
    if (header) {
        window.addEventListener('scroll', function () {
            header.classList.toggle('scrolled', window.scrollY > 60);
        });
    }

    // ---- Validación formulario ----
    const form = document.getElementById('contact-form');
    if (form) {
        const nombreInput  = document.getElementById('nombre');
        const mensajeInput = document.getElementById('mensaje');

        [nombreInput, mensajeInput].forEach(function (f) {
            if (f) {
                f.addEventListener('input', function () {
                    if (this.value.trim()) this.style.borderColor = '';
                });
            }
        });

        form.addEventListener('submit', function (e) {
            let valid = true;
            [nombreInput, mensajeInput].forEach(function (f) {
                if (f && !f.value.trim()) { 
                    f.style.borderColor = '#e53935'; 
                    valid = false; 
                } else if (f) {
                    f.style.borderColor = '';
                }
            });
            if (!valid) { 
                e.preventDefault(); 
                alert('Por favor completá los campos obligatorios (*).'); 
            }
        });
    }

    // ---- Footer Slider automático ----
    const track = document.getElementById('fs-track');
    const dots   = document.querySelectorAll('.fs-dot');
    let currentSlide = 0;

    if (track && dots.length > 0) {
        function goToSlide(i) {
            currentSlide = i;
            track.style.transform = 'translateX(-' + (i * 100) + '%)';
            dots.forEach(function (d, idx) { d.classList.toggle('active', idx === i); });
        }
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setInterval(function () { goToSlide((currentSlide + 1) % dots.length); }, 5000);
        }
        dots.forEach(function (d, i) { d.addEventListener('click', function () { goToSlide(i); }); });
    }

    // ---- Menú desplegable de usuario (Header) ----
    const userMenuBtn  = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');

    if (userMenuBtn && userDropdown) {
        userMenuBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = userDropdown.classList.toggle('open');
            userMenuBtn.classList.toggle('active', isOpen);
            userMenuBtn.setAttribute('aria-expanded', isOpen);
        });

        // Cerrar dropdown al hacer clic fuera
        document.addEventListener('click', function (e) {
            if (!userDropdown.contains(e.target) && !userMenuBtn.contains(e.target)) {
                userDropdown.classList.remove('open');
                userMenuBtn.classList.remove('active');
                userMenuBtn.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && userDropdown.classList.contains('open')) userMenuBtn.click();
        });
    }
    
});
