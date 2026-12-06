
/*Carrusel/ slider del sitio*/

// seleccionamos los contenedores
const tarjetas = document.querySelectorAll(".tarjeta");

// Sseleccionamos los botones
const puntos = document.querySelectorAll(".punto");

// Indicaremos el actal contenedor
let actual = 0;


// Funcion patrair cambiando que se targeta seguira
function mostrarTarjeta(numero) {

    // Quitamos la anterior
    tarjetas[actual].classList.remove("activa");
    puntos[actual].classList.remove("activo");

    // Se actualiza el numeor 
    actual = numero;

    // activamos nuevamente la targeta
    tarjetas[actual].classList.add("activa");
    puntos[actual].classList.add("activo");

}


// Canbio de 5segundos por bloque
setInterval(function() {

    let siguiente = (actual + 1) % tarjetas.length;

    mostrarTarjeta(siguiente);

}, 5000);


// se puede cambiar el boton o puntitos de manera manual
puntos.forEach(function(punto, indice) {

    punto.addEventListener("click", function() {

        mostrarTarjeta(indice);

    });

});
const numeroWhatsApp = "522214335736";

document.querySelector("#numeroVisible").textContent = "+" + numeroWhatsApp;
document.querySelector("#enlaceWhatsApp").href =
  "https://wa.me/" + numeroWhatsApp;

document.querySelector("#formularioWhatsApp").addEventListener("submit", (evento) => {
  evento.preventDefault();

  const nombre = document.querySelector("#nombre").value.trim();
  const correo = document.querySelector("#correo").value.trim();
  const telefono = document.querySelector("#telefono").value.trim();
  const motivo = document.querySelector("#motivo").value.trim();

  const mensaje =
    `Hola, quiero formar parte de tu coro.\n\n` +
    `Nombre: ${nombre}\n` +
    `Correo: ${correo}\n` +
    `Teléfono: ${telefono}\n` +
    `Motivo: ${motivo}`;

  const url = `https://wa.me/${numeroWhatsApp}?text=${encodeURIComponent(mensaje)}`;
  window.open(url, "_blank");
});