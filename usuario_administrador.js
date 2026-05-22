alert("Administrador");

const body=document.querySelector("body");

const divAdmin=document.createElement("div");
divAdmin.classList.add("admin");

// Boton alta genero
const botonAG=document.createElement("button");
botonAG.id="botonAG";
botonAG.textContent="Añadir genero";



// boton alta videojuego
const botonAV=document.createElement("button");
botonAV.id="botonAV";
botonAV.textContent="Aprobar videojuego";

divAdmin.appendChild(botonAG);
divAdmin.appendChild(botonAV);

body.appendChild(divAdmin);

// Seleccionar vista alta genero
const sbotonAG=document.querySelector("#botonAG");

sbotonAG.addEventListener("click", ()=>{
    divAdmin.remove();

    const divAG=document.createElement("div");
    divAG.classList.add("divAG");

    // Elementos vista alta genero
    const labelAG=document.createElement("label");
    labelAG.textContent="Genero:";

    const inputAG=document.createElement("input");
    inputAG.id="inputAG";
    inputAG.type="text";

    const botonAG_A=document.createElement("button");
    botonAG_A.id="botonAG_A";
    botonAG_A.textContent="Añadir genero";

    divAG.appendChild(labelAG);
    divAG.appendChild(inputAG);
    divAG.appendChild(botonAG_A);

    body.appendChild(divAG);

    // Evento alta genero
    const sbotonAG_A=document.querySelector("#botonAG_A");

    sbotonAG_A.addEventListener("click", ()=>{
        const valorGenero=document.getElementById("inputAG").value;

        const opciones={
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({
                nombre_genero:valorGenero
            })
        } // Fin opciones 
        
        fetch('Controladores/altaGenero.php',opciones)
        .then(response=>response.json())
        .then(datos=>{
            if(datos.funciona){
                alert("Genero añadido correctamente");
            }
            else{
                alert("Error al añadir genero");
            }
        }) // fin fetch alta genero
        

    })

}) // Evento vista alta genero

// Seleccionar vista validar videojuego
const sbotonVV=document.querySelector("#botonAV");

sbotonVV.addEventListener("click", ()=>{

    divAdmin.remove();

    const divVV=document.createElement("div");
    divVV.classList.add("divFormulario");

    const labelTituloVV=document.createElement("label");
    labelTituloVV.textContent="Selecciona un videojuego:";

    const selectTituloVV=document.createElement("select");
    selectTituloVV.id="selectTituloVV";

    fetch('Controladores/listaVideojuegosPendientes.php')
    .then(response=>response.json())
    .then(datos=>{
        if(datos.funciona && datos.videojuegos.length > 0){
            datos.videojuegos.forEach(videojuego =>{
                const opcion=document.createElement("option");
                opcion.value=videojuego.id; 
                opcion.textContent=videojuego.titulo_videojuego;
                selectTituloVV.appendChild(opcion);
            });
        } else {
            const opcion=document.createElement("option");
            opcion.textContent="No hay videojuegos pendientes";
            selectTituloVV.appendChild(opcion);
        }
    });

    const botonVV_A=document.createElement("button");
    botonVV_A.id="botonVV_A";
    botonVV_A.textContent="Aprobar videojuego";

    divVV.appendChild(labelTituloVV);
    divVV.appendChild(selectTituloVV);
    divVV.appendChild(botonVV_A);

    body.appendChild(divVV);

    // Evento aprobar videojuego
    botonVV_A.addEventListener("click", ()=>{
        const idSeleccionado=document.getElementById("selectTituloVV").value;

        const opciones={
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({
                id_videojuego: idSeleccionado
            })
        }

        fetch('Controladores/validarVideojuego.php', opciones)
        .then(response=>response.json())
        .then(datos=>{
            if(datos.funciona){
                alert("Videojuego aprobado correctamente");
                // Eliminar la opcion del select
                const select=document.getElementById("selectTituloVV");
                select.remove(select.selectedIndex);
            } else {
                alert("Error al aprobar el videojuego");
            }
        });
    });

}); // Evento Vista validar videojuego