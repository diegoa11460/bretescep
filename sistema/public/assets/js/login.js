// Cerró sesión o borró su cuenta: el carrito no queda para quien use después este navegador
if (document.body.hasAttribute('data-vaciar-carrito')) {
    try { localStorage.removeItem('carrito'); localStorage.removeItem('carrito-aviso'); } catch (e) { /* sin almacenamiento */ }
}

// Mostrar u ocultar la contraseña
document.querySelectorAll('.btn-toggle-pass').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = btn.parentElement.querySelector('input');
        const icon = btn.querySelector('i');
        const mostrar = input.type === 'password';
        input.type = mostrar ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !mostrar);
        icon.classList.toggle('fa-eye-slash', mostrar);
        btn.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
});

// Las dos contraseñas tienen que ser iguales: data-repite dice cuál es el otro campo
document.querySelectorAll('[data-repite]').forEach(function (repetida) {
    const clave = document.getElementById(repetida.dataset.repite);
    const aviso = document.getElementById(repetida.getAttribute('aria-describedby'));

    function comparar() {
        const iguales = clave.value === repetida.value;
        repetida.setCustomValidity(iguales || !repetida.value ? '' : 'Las contraseñas no coinciden.');
        // Mientras la está escribiendo no se marca error: solo si ya no puede coincidir
        const error = !iguales && !clave.value.startsWith(repetida.value);
        aviso.classList.toggle('mal', error);
        aviso.textContent = !repetida.value ? '' : iguales ? 'Las contraseñas coinciden.' : error ? 'Las contraseñas no coinciden.' : '';
    }
    clave.addEventListener('input', comparar);
    repetida.addEventListener('input', comparar);
});

// Contraseña nueva: dice si es segura mientras se escribe. El control que vale es el de Clave::debilidad()
document.querySelectorAll('.fuerza').forEach(function (medidor) {
    const clave   = document.getElementById(medidor.dataset.campo);
    const texto   = medidor.querySelector('.fuerza-texto');
    const tramos  = medidor.querySelectorAll('.fuerza-barra span');
    const reglas  = medidor.querySelectorAll('.fuerza-reglas li');
    const ayuda   = texto.textContent;
    const comunes = JSON.parse(medidor.dataset.comunes);
    const datos   = JSON.parse(medidor.dataset.datos);
    const campos  = ['nombre', 'usuario', 'email'].map(nombre => clave.form.elements[nombre]).filter(Boolean);

    const simplificar = valor => valor.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '');

    function adivinable(valor) {
        let resto = simplificar(valor);
        if (new Set(resto).size < 5) return true;
        datos.concat(campos.map(campo => campo.value))
            .flatMap(dato => simplificar(dato.replace(/@.*$/, '')).split(/[^\p{L}\p{N}]+/u))
            .concat(comunes)
            .filter(palabra => palabra.length >= 3)
            .sort((a, b) => b.length - a.length)
            .forEach(palabra => { resto = resto.split(palabra).join(''); });
        return [...resto].length < 6;
    }

    function revisar() {
        const valor   = clave.value;
        const larga   = [...valor].length >= 8;
        const cumple  = [larga, /\p{Lu}/u.test(valor), /\d/.test(valor), larga && !adivinable(valor)];
        const cuantas = cumple.filter(Boolean).length;
        const segura  = cuantas === cumple.length;
        const facil   = cuantas === 3 && !cumple[3];
        const mensaje = !valor ? ayuda
            : segura ? 'Contraseña segura'
            : facil ? 'Contraseña insegura: es fácil de adivinar. No uses tu nombre, tu usuario ni palabras comunes.'
            : 'Contraseña insegura';

        medidor.dataset.nivel = !valor ? '' : segura ? 'segura' : 'insegura';
        tramos.forEach((tramo, i) => tramo.classList.toggle('lleno', valor !== '' && i < Math.max(cuantas, 1)));
        reglas.forEach((regla, i) => regla.classList.toggle('bien', cumple[i]));
        if (texto.textContent !== mensaje) texto.textContent = mensaje;
        clave.setCustomValidity(!valor || segura ? '' : facil ? mensaje : 'Contraseña insegura: usá 8 caracteres o más, con mayúsculas y números.');
    }
    // Todo el formulario: si después cambia el nombre o el usuario, se vuelve a revisar
    clave.form.addEventListener('input', revisar);
    revisar();
});

// Cuenta regresiva para pedir otro código. Las palabras son las mismas que en cuanto_falta(), del servidor
(function () {
    const boton = document.querySelector('[data-otro-en]');
    const aviso = document.querySelector('[data-falta]');
    if (!boton && !aviso) return;
    const palabras = function (s) {
        const [n, nombre] = s <= 60 ? [s, 'segundo'] : s <= 3600 ? [Math.ceil(s / 60), 'minuto'] : [Math.ceil(s / 3600), 'hora'];
        return n + ' ' + nombre + (n === 1 ? '' : 's');
    };
    const texto = boton && boton.textContent;
    const inicio = Date.now(); // por el reloj: si el celular duerme la página, no se atrasa
    const quedan = total => Math.max(0, total - Math.floor((Date.now() - inicio) / 1000));
    const paso = function () {
        const b = boton ? quedan(Number(boton.dataset.otroEn)) : 0;
        const a = aviso ? quedan(Number(aviso.dataset.falta)) : 0;
        if (boton) {
            boton.disabled = b > 0;
            boton.textContent = b > 0 ? texto + ' en ' + palabras(b) : texto;
        }
        if (aviso) {
            if (a > 0) aviso.textContent = palabras(a);
            else aviso.closest('[data-espera]').textContent = 'Ya podés pedir otro código.';
        }
        if (a <= 0 && b <= 0) clearInterval(reloj);
    };
    const reloj = setInterval(paso, 1000);
    paso();
})();
