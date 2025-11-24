if (document.getElementById("formCreate")) {
  const form = document.getElementById("formCreate");

  form.addEventListener("submit", async (ev) => {
    ev.preventDefault();
    const data = new FormData(form);

    const user = {
      nombre: data.get("nombre").trim(),
      email: data.get("email").trim(),
      rol: data.get("rol").trim(),
      password: data.get("password").trim(),
    };

    if (!user.nombre || !user.email || !user.rol || !user.password) {
      mostrarMensajeDeEstado("error", "Rellena todos los campos");
      return;
    }

    try {
      const json = await fetchJSON(`${URL_API_SERVIDOR}?action=create`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(user)
      });
      if (!json.ok) throw new Error(json.error);

      form.reset();
      mostrarMensajeDeEstado("ok", "Usuario creado correctamente");

      setTimeout(() => (window.location = "/adminpannel.php"), 800);
    } catch (e) {
      mostrarMensajeDeEstado("error", e.message);
    }
  });
}