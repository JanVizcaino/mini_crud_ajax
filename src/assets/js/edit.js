if (document.getElementById("formEdit")) {
  const form = document.getElementById("formEdit");
  const label = document.getElementById("etiqueta-usuario");

  document.addEventListener("DOMContentLoaded", async () => {
    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");
    if (!id) return;

    try {
      const json = await fetchJSON(`${URL_API_SERVIDOR}?action=list`);
      if (!json.ok) throw new Error(json.error);

      const usuario = json.data.find((u) => String(u.id) === String(id));
      if (!usuario) throw new Error("Usuario no encontrado");

      form.dataset.id = usuario.id;
      label.textContent = usuario.id;
      document.getElementById("campo-nombre").value = usuario.nombre;
      document.getElementById("campo-email").value = usuario.email;
      document.getElementById("campo-rol").value = usuario.rol;
    } catch (e) {
      mostrarMensajeDeEstado("error", e.message);
    }
  });

  form.addEventListener("submit", async (ev) => {
    ev.preventDefault();

    const data = new FormData(form);
    const user = {
      id: form.dataset.id,
      nombre: data.get("nombre").trim(),
      email: data.get("email").trim(),
      rol: data.get("rol").trim(),
    };

    try {
      const json = await fetchJSON(`${URL_API_SERVIDOR}?action=edit`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(user)
      });
      if (!json.ok) throw new Error(json.error);

      mostrarMensajeDeEstado("ok", "Usuario actualizado");

      setTimeout(() => { window.location = "/adminpannel.php"; }, 1000); 
    } catch (e) {
      mostrarMensajeDeEstado("error", e.message);
    }
  });
}
