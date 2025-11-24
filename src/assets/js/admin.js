if (document.getElementById("tbody")) {
  const nodoCuerpoTablaUsuarios = document.getElementById("tbody");
  const nodoFilaEstadoVacio = document.getElementById("fila-estado-vacio");

  function renderizarTablaDeUsuarios(arrayUsuarios) {
    nodoCuerpoTablaUsuarios.innerHTML = "";

    if (!arrayUsuarios || arrayUsuarios.length === 0) {
      if (nodoFilaEstadoVacio) nodoFilaEstadoVacio.hidden = false;
      return;
    }
    nodoFilaEstadoVacio.hidden = true;

    arrayUsuarios.forEach((usuario) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${convertirATextoSeguro(usuario.id)}</td>
        <td>${convertirATextoSeguro(usuario.nombre)}</td>
        <td>${convertirATextoSeguro(usuario.email)}</td>
        <td>${convertirATextoSeguro(usuario.rol)}</td>
        <td>
          <button data-id="${usuario.id}" data-funcion="eliminar">Eliminar</button>
          <button data-id="${usuario.id}" data-funcion="editar">Editar</button>
        </td>`;
      nodoCuerpoTablaUsuarios.appendChild(tr);
    });
  }

  async function obtenerYMostrarListadoDeUsuarios() {
    try {
      const json = await fetchJSON(`${URL_API_SERVIDOR}?action=list`);
      if (!json.ok) throw new Error(json.error);
      renderizarTablaDeUsuarios(json.data);
    } catch (e) {
      mostrarMensajeDeEstado("error", e.message);
    }
  }

  nodoCuerpoTablaUsuarios.addEventListener("click", async (ev) => {
    const boton = ev.target.closest("button");
    if (!boton) return;
    const accion = boton.dataset.funcion;
    const id = boton.dataset.id;

    if (accion === "editar") {
      window.location = `/editUser.php?id=${id}`;
      return;
    }

    if (accion === "eliminar") {
      if (!confirm("¿Eliminar usuario?")) return;
      try {
        const json = await fetchJSON(`${URL_API_SERVIDOR}?action=delete`, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ index: id })
        });
        if (!json.ok) throw new Error(json.error);
        renderizarTablaDeUsuarios(json.data);
        mostrarMensajeDeEstado("ok", "Usuario eliminado");
      } catch (e) {
        mostrarMensajeDeEstado("error", e.message);
      }
    }
  });

  obtenerYMostrarListadoDeUsuarios();
}