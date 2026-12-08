const filtros = document.getElementById("filtros");
const nombre = document.getElementById("nombre");
const estado = document.getElementById("estado");
const filas = document.getElementById("filas-naves");
const resumen = document.getElementById("resumen");
let peticionActual;

function mostrarNaves(naves) {
    filas.replaceChildren();
    for (const nave of naves) {
        const fila = filas.insertRow();
        const valores = [nave.NOMBRENAVE, nave.MODELO, nave.CAPACIDAD, nave.ESTADO,
            nave.PILOTOASIGNADO, nave.DESTINO, nave.FECHASALIDA];
        for (const valor of valores) {
            fila.insertCell().textContent = valor ?? "—";
        }
    }
    if (naves.length === 0) {
        resumen.textContent = "No hay naves que coincidan con los filtros.";
    } else {
        resumen.textContent = naves.length === 1 ? "1 nave encontrada." : naves.length + " naves encontradas.";
    }
}

async function consultar() {
    // Si se sigue escribiendo, la respuesta anterior ya no corresponde al filtro visible.
    if (peticionActual) peticionActual.abort();
    const texto = nombre.value.trim();
    if (Array.from(texto).length > 50 || estado.selectedIndex < 0) {
        filas.replaceChildren();
        resumen.textContent = "Elegí un estado válido y buscá con un máximo de 50 caracteres.";
        return;
    }

    peticionActual = new AbortController();
    const parametros = new URLSearchParams({ c: "naves", a: "listar", estado: estado.value, nombre: texto });
    resumen.textContent = "Consultando naves…";
    try {
        const respuesta = await fetch("index.php?" + parametros, { signal: peticionActual.signal });
        if (respuesta.status === 401) {
            window.location.assign("index.php?c=login&a=index");
            return;
        }
        const datos = await respuesta.json();
        if (respuesta.ok) {
            mostrarNaves(datos.naves);
        } else {
            filas.replaceChildren();
            resumen.textContent = datos.mensaje;
        }
    } catch (error) {
        if (error.name !== "AbortError") {
            filas.replaceChildren();
            resumen.textContent = "No se pudo cargar la consulta. Revisá la conexión y volvé a intentarlo.";
        }
    }
}

nombre.addEventListener("input", consultar);
estado.addEventListener("change", consultar);
filtros.addEventListener("submit", (evento) => {
    evento.preventDefault();
    consultar();
});
document.getElementById("limpiar").addEventListener("click", () => {
    filtros.reset();
    nombre.focus();
    consultar();
});
consultar();
