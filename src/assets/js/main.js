const URL_API_SERVIDOR = "/api.php";

function mostrarMensajeDeEstado(tipoEstado, textoMensaje) {
  const zona = document.getElementById("msg");
  if (!zona) return;
  zona.className = tipoEstado;
  zona.textContent = textoMensaje;
  if (tipoEstado !== "") {
    setTimeout(() => {
      zona.className = "";
      zona.textContent = "";
    }, 2000);
  }
}

function convertirATextoSeguro(t) {
  return String(t)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#39;");
}

async function fetchJSON(url, opciones = {}) {
  const res = await fetch(url, opciones);
  return await res.json();
}