"use strict";

// Script para poder cambiar la imágen principal de la galería en la vista de detalles del animal
const galeria = document.querySelector("#galeria");

// Realizo esta comprobación para evitar crear eventos con elementos nulos 
if(galeria) {
    galeria.addEventListener("click", (e) => {
        if(e.target.tagName!="IMG") 
            return;

        const imagenes = document.querySelectorAll('img');

        if (imagenes === undefined) return;

        const imgPrincipal = document.querySelector('#imgPrincipal');
        const imgAux = imgPrincipal.src;

        imgPrincipal.classList.add("opacity-0");

        setTimeout(() => {
            imgPrincipal.src = e.target.src;
            e.target.src = imgAux;

            imgPrincipal.classList.remove("opacity-0");

        }, 300);

    });
}

