document.addEventListener("DOMContentLoaded", () => {

  // Buscador del listado: filtra las tarjetas de la página actual mientras escribes
  const formBuscar = document.getElementById("formBuscar");
  if (formBuscar) {
    const campo = document.getElementById("campoBuscar");
    const tarjetas = document.querySelectorAll("#gridPeticiones .col");
    const sinResultados = document.getElementById("sinResultados");

    const filtrar = () => {
      const texto = campo.value.trim().toLowerCase();
      let visibles = 0;
      tarjetas.forEach(col => {
        const coincide = col.textContent.toLowerCase().includes(texto);
        col.classList.toggle("d-none", !coincide);
        if (coincide) visibles++;
      });
      if (sinResultados) sinResultados.classList.toggle("d-none", visibles > 0);
    };
    formBuscar.addEventListener("submit", e => { e.preventDefault(); filtrar(); });
    campo.addEventListener("input", filtrar);
  }
});
