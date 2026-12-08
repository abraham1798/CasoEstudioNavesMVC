const formulario = document.getElementById("form-mision");
const nave = document.getElementById("nave");
const piloto = document.getElementById("piloto");
const destino = document.getElementById("destino");
const boton = document.getElementById("asignar");
const aviso = document.getElementById("aviso-mision");
const campos = [nave, piloto, destino];
formulario.noValidate = true;

function validar(campo) {
    const valor = campo.value.trim();
    let mensaje = "";
    if (valor === "") {
        mensaje = campo === nave ? "Seleccioná una nave." : "Completá este campo.";
    } else if (Array.from(valor).length > 50) {
        mensaje = "El máximo es de 50 caracteres.";
    }
    document.getElementById("error-" + campo.name).textContent = mensaje;
    campo.setAttribute("aria-invalid", mensaje === "" ? "false" : "true");
    return mensaje === "";
}

for (const campo of campos) {
    campo.addEventListener(campo === nave ? "change" : "input", () => validar(campo));
    campo.addEventListener("blur", () => validar(campo));
}

formulario.addEventListener("submit", async (evento) => {
    evento.preventDefault();
    if (boton.disabled) return;
    const invalidos = campos.filter((campo) => !validar(campo));
    if (invalidos.length > 0) {
        invalidos[0].focus();
        return;
    }

    const opcion = nave.selectedOptions[0];
    const pregunta = "¿Asignar " + opcion.text + " a " + piloto.value.trim() + " con destino a " + destino.value.trim() + "?";
    if (!window.confirm(pregunta)) return;

    boton.disabled = true;
    aviso.textContent = "Registrando la misión…";
    try {
        const respuesta = await fetch(formulario.action, { method: "POST", body: new FormData(formulario) });
        if (respuesta.status === 401) {
            window.location.assign("index.php?c=login&a=index");
            return;
        }
        const datos = await respuesta.json();
        if (respuesta.ok) {
            window.location.assign("index.php?c=naves&a=index");
            return;
        }
        aviso.textContent = datos.mensaje;
        if (respuesta.status === 409) {
            opcion.remove();
            if (nave.options.length === 1) aviso.textContent = "Ya no quedan naves disponibles.";
        }
    } catch (error) {
        aviso.textContent = "Se perdió la respuesta. Revisá la consulta antes de volver a asignar.";
    } finally {
        boton.disabled = nave.options.length === 1;
    }
});
