"use strict";
const btnMostrarOcultarPassword = document.querySelector('#btnMostrarOcultarPassword');
// Evento para mostrar y ocultar la contraseña
if(btnMostrarOcultarPassword) {
    const inputPassword = document.querySelector('#password');
    const iconoMostrar = document.querySelector('#iconoMostrar');
    const iconoOcultar = document.querySelector('#iconoOcultar');

    btnMostrarOcultarPassword.addEventListener('click', () => {
        if (inputPassword.type === 'password') {
            inputPassword.type = 'text';

            iconoMostrar.classList.remove("hidden");
            iconoOcultar.classList.add("hidden");

        } else {
            inputPassword.type = 'password';

            iconoOcultar.classList.remove("hidden");
            iconoMostrar.classList.add("hidden");
        }
    });
}
    
