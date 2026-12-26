// Función para mostrar / ocultar contraseña
function togglePass(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Registro: las dos contraseñas tienen que ser iguales
(function () {
    const clave    = document.getElementById('reg-pass');
    const repetida = document.getElementById('reg-pass2');
    if (!clave || !repetida) return;
    const aviso = document.getElementById('reg-pass-aviso');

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
})();
