const formLogin = document.getElementById('formLogin');
const loginMsg = document.getElementById('login-msg');

formLogin.addEventListener('submit', async (e) => {
    e.preventDefault();

    const datos = {
        email: formLogin.email.value.trim(),
        password: formLogin.password.value.trim()
    };

    if (!datos.email || !datos.password) {
        loginMsg.textContent = 'Todos los campos son obligatorios';
        return;
    }

    try {
        const resp = await fetch('/login_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });
        const data = await resp.json();

        if (data.ok) {
            loginMsg.textContent = `¡Bienvenido, ${data.usuario.nombre}!`;

            // Redirección según rol
            const rol = data.usuario.rol;
            if (rol === 'admin') {
                window.location.href = '/adminpannel.php';
            } else {
                window.location.href = '/sociograma.php';
            }

        } else {
            loginMsg.textContent = data.mensaje;
        }
    } catch (err) {
        loginMsg.textContent = 'Error de conexión';
        console.error(err);
    }
});
