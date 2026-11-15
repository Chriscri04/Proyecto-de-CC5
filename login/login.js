// Mostrar u ocultar la contraseña del formulario.
const boton = document.getElementById('mostrar-password');
const password = document.getElementById('password');

boton.hidden = false;

boton.addEventListener('click', function () {
    if (password.type === 'password') {
        password.type = 'text';
        boton.setAttribute('aria-label', 'Ocultar contraseña');
        boton.setAttribute('aria-pressed', 'true');
        boton.querySelector('i').className = 'fa-solid fa-eye-slash';
    } else {
        password.type = 'password';
        boton.setAttribute('aria-label', 'Mostrar contraseña');
        boton.setAttribute('aria-pressed', 'false');
        boton.querySelector('i').className = 'fa-solid fa-eye';
    }
});
