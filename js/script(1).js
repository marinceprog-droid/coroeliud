document.addEventListener("DOMContentLoaded", () => {
  const paginas = document.querySelectorAll(".evento-coro");
  const anterior = document.querySelector("#anterior");
  const siguiente = document.querySelector("#siguiente");

  if (!paginas.length || !anterior || !siguiente) {
    console.error("No se encontraron las páginas o los botones.");
    return;
  }

  let actual = 0;
  let girando = false;

  paginas.forEach(pagina => pagina.classList.remove("activo"));
  paginas[0].classList.add("activo");

  function pasarPagina(direccion) {
    if (girando) return;

    girando = true;
    const vieja = paginas[actual];
    const nuevoIndice = (actual + direccion + paginas.length) % paginas.length;
    const nueva = paginas[nuevoIndice];

    nueva.classList.add("activo");

    if (direccion > 0) {
      vieja.classList.add("girar-siguiente");
    } else {
      nueva.classList.add("girar-anterior");
    }

    setTimeout(() => {
      vieja.classList.remove("activo", "girar-siguiente");
      nueva.classList.remove("girar-anterior");
      nueva.classList.add("activo");
      actual = nuevoIndice;
      girando = false;
    }, 700);
  }

  anterior.addEventListener("click", () => pasarPagina(-1));
  siguiente.addEventListener("click", () => pasarPagina(1));
});