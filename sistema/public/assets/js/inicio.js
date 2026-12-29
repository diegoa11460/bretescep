// Entrada de la página de Inicio, con GSAP. Se carga en el <head>, antes de que se vea la portada.
// Si GSAP no está, o la persona pidió menos movimiento en su equipo, el Inicio se ve igual que siempre.
(function () {
    if (!window.gsap || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Esconde lo que va a entrar, para que no aparezca un instante antes de moverse (style.css)
    const raiz = document.documentElement;
    raiz.classList.add('con-gsap');

    document.addEventListener('DOMContentLoaded', function () {
        const conAnimacion = document.querySelectorAll('.hero-text, .item');
        conAnimacion.forEach(parte => parte.removeAttribute('data-animate')); // reemplaza a la animación de CSS
        raiz.classList.remove('con-gsap');

        // Los botones y los íconos ya se mueven con CSS al tocarlos: se pausa mientras entran
        gsap.set('.cta-group .btn', { transition: 'none' });
        const entrada = { duration: 0.7, ease: 'power3.out', clearProps: 'opacity,transform,transition' };

        // Portada: primero el título, después el texto y los botones
        gsap.timeline({ defaults: entrada })
            .from('.hero-foto', { scale: 1.06, duration: 1.6 }, 0)
            .from('.hero-linea', { opacity: 0, y: 36, stagger: 0.1 }, 0.1)
            .from('.slogan', { opacity: 0, y: 24 }, 0.35)
            .from('.cta-group .btn', { opacity: 0, y: 20, stagger: 0.08 }, 0.48);

        // El carrusel, si hay, entra desde la derecha cuando su foto ya está cargada
        const lado = document.querySelector('.footer-slider');
        const foto = lado && lado.querySelector('img');
        if (foto) {
            gsap.set(lado, { opacity: 0 });
            const entrar = () => gsap.fromTo(lado, { opacity: 0, x: 48 }, { ...entrada, opacity: 1, x: 0, duration: 0.9, delay: 0.15 });
            foto.decode().then(entrar, entrar);
        }

        // Ventajas: de a una, recién cuando se llega a ellas
        const barra = document.querySelector('.bar-grid');
        if (barra) {
            const ventajas = gsap.timeline({ paused: true, defaults: entrada })
                .from('.item', { opacity: 0, y: 16, stagger: 0.07 });
            new IntersectionObserver(function (vistas, vigia) {
                if (!vistas.some(vista => vista.isIntersecting)) return;
                vigia.disconnect();
                ventajas.play();
            }, { threshold: 0.2 }).observe(barra);
        }
    });
})();
