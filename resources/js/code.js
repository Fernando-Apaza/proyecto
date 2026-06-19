"use strict";

const btnEditar = document.querySelector("#btnEditar");

// Evento que habilita el menú de edición de usuario
if(btnEditar) {
    btnEditar.addEventListener("click", () => {
    
        document.querySelector("#txtName").disabled = false;
        document.querySelector("#txtApellidos").disabled = false;
        document.querySelector("#nTelefono").disabled = false;
        document.querySelector("#txtFechaNacimiento").disabled = false;
        document.querySelector("#txtCodigoPostal").disabled = false;
        document.querySelector("#btnGuardar").disabled = false;
    });
}



const btnMostrarFiltro = document.querySelector("#btnMostrarFiltro");

// Evento que muestra el filtro (No esta implementado el filtro)
if(btnMostrarFiltro) {
    btnMostrarFiltro.addEventListener("click", () => {
    const form = document.querySelector("#formFiltro");

    if(form.hidden) {
        form.hidden = false;
        btnMostrarFiltro.textContent = "Ocultar filtro";
    }
    else {
        form.hidden = true;
        btnMostrarFiltro.textContent = "Mostrar filtro";
    }
});
}


const btnEliminarCuenta = document.querySelector("#btnEliminarCuenta");

// Evento que muestra el formulario de eliminar cuenta
if(btnEliminarCuenta) {
    btnEliminarCuenta.addEventListener("click", () => {
        const divEliminarCuenta = document.querySelector("#divEliminarCuenta");

        divEliminarCuenta.hidden = false;

        document.querySelector("#btnCancelarEliminar").addEventListener("click", () =>{
            divEliminarCuenta.hidden = true;
        });
    });
}


// Evento para transformar el menú de navegación en un menú hamburguesa
const btn = document.querySelector("#btnMenu");

const menu = document.querySelector("#menuDropdown");
    
btn.addEventListener("click", (e) => {
    // Utilizamo este método para evitar que se ejecute el evento de click del documento
    e.stopPropagation();
    menu.classList.toggle("hidden");
});

// Evento para ocultar el menu al hacer click fuera
document.addEventListener("click", function (e) {
    if (!menu.contains(e.target) && !btn.contains(e.target)) {
        menu.classList.add("hidden");
    }
});

// Evento para ocultar el menu cuando pulsamos la tecla ESC
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        menu.classList.add("hidden");
    }
});
