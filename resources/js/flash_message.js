"use strict";

// Script para ocultar el mensaje flash con un fade out después de 5 segundos
// Este script se cargará tanto en <x-guest-layout> como en <x-app-layout>
const flash_message = document.querySelector(".flash-message");

if(flash_message) {

    setTimeout(() => {
         flash_message.classList.add("opacity-0");

    }, 3000);
}
