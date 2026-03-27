function agregarfila() {
    const cuerpo = document.getElementById("cuerpo");
    const filaOriginal = cuerpo.querySelector("tr");
    const filaClonada = filaOriginal.cloneNode(true);

    // Resetea el select al valor por defecto
    filaClonada.querySelector("select").selectedIndex = 0;

    // Resetea los inputs a vacío
    filaClonada.querySelectorAll("input").forEach(input => input.value = "");

    cuerpo.appendChild(filaClonada);
}

document.addEventListener("DOMContentLoaded", () => {
    agregarfila(); 
});