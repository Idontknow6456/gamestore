alert("Usuario normal");

// Seleccionar body

const body=document.querySelector("body");

// Vista cabecera

const divCabecera=document.createElement("div");
divCabecera.classList.add("cabecera");

// Elementos cabecera

const logo=document.createElement("img");
logo.src="Logo.png";

// Mostrar de saldo en la cabecera
const spanSaldo=document.createElement("span");
spanSaldo.id="spanSaldo";
spanSaldo.textContent="Saldo: cargando...";

// Funcion para actualizar el saldo mostrado en cabecera
function actualizarSaldo(){
    fetch('Controladores/obtenerSaldo.php')
    .then(response=>response.json())
    .then(datos=>{
        if(datos.funciona){
            spanSaldo.textContent="Saldo: "+datos.saldo+"€";
        }
    });
}


// Elementos cabezera

const inputBusqueda=document.createElement("input");
inputBusqueda.id="inputBusqueda";
inputBusqueda.type="text";

const selectGenero=document.createElement("select");
selectGenero.id="selectGenero";

const botonConfig=document.createElement("button");
botonConfig.id="botonConfig";
botonConfig.textContent="Configuracion";

fetch('Controladores/listaGenero.php')
.then(response=>response.json())
.then(datos=>{

    const opcion = document.createElement("option");
    opcion.value = "Todos";
    opcion.textContent = "Todos";
    selectGenero.appendChild(opcion);

    if(datos.funciona){
        datos.generos.forEach(genero => {
            const opcion = document.createElement("option");
            opcion.value = genero.nombre_genero;
            opcion.textContent = genero.nombre_genero;
            selectGenero.appendChild(opcion);
        });
    }

    
}) // fin fetch lista genero

selectGenero.addEventListener("change", () => {
    const generoSeleccionado = selectGenero.value;

    const opciones = {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            genero: generoSeleccionado
        })
    } // Fin opciones

    fetch('Controladores/listaVideojuegos.php', opciones)
    .then(response => response.json())
    .then(datos => {
        if(datos.funciona){
            mostrarVideojuegos(datos.videojuegos);
        }
    });
});

divCabecera.appendChild(logo);
divCabecera.appendChild(inputBusqueda);
divCabecera.appendChild(selectGenero);
divCabecera.appendChild(spanSaldo);
divCabecera.appendChild(botonConfig);

body.appendChild(divCabecera);

// Actualizar saldo
actualizarSaldo();

// Vista en donde se mostrarán los videojuegos
const divVideojuegos = document.createElement("div");
divVideojuegos.id = "divVideojuegos";
body.appendChild(divVideojuegos);


function mostrarVideojuegos(lista) {
    divVideojuegos.innerHTML = "";

    if(lista.length === 0){
        const p = document.createElement("p");
        p.textContent = "No hay videojuegos disponibles.";
        divVideojuegos.appendChild(p);
        return;
    }

    lista.forEach(videojuego => {

    const divVideojuegoListaValido = document.createElement("div");
    divVideojuegoListaValido.classList.add("cardVideojuego");

    const titulo = document.createElement("h3");
    titulo.textContent = videojuego.titulo_videojuego;

    const descripcion = document.createElement("p");
    descripcion.textContent = videojuego.descripcion;

    const precio = document.createElement("p");
    precio.textContent = "Precio: " + videojuego.precio + "€";

    const genero = document.createElement("p");
    genero.textContent = "Género: " + videojuego.genero;

    const plataforma = document.createElement("p");
    plataforma.textContent = "Plataforma: " + videojuego.plataforma;

    const imagen = document.createElement("img");
    imagen.src = "Imagenes/"+videojuego.imagen;
    imagen.alt = videojuego.titulo_videojuego;
    imagen.style.width = "100px";
    imagen.style.height="100px";

    divVideojuegoListaValido.appendChild(imagen);
    divVideojuegoListaValido.appendChild(titulo);
    divVideojuegoListaValido.appendChild(descripcion);
    divVideojuegoListaValido.appendChild(precio);
    divVideojuegoListaValido.appendChild(genero);
    divVideojuegoListaValido.appendChild(plataforma);

    // Boton comprar videojuego
    const botonComprar=document.createElement("button");
    botonComprar.classList.add("botonComprar");
    botonComprar.textContent="Comprar";
    botonComprar.dataset.id=videojuego.id;

    botonComprar.addEventListener("click", ()=>{
        const idVideojuego=botonComprar.dataset.id;

        const opciones={
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({
                id_videojuego: idVideojuego
            })
        };

        fetch('Controladores/comprarVideojuego.php', opciones)
        .then(response=>response.json())
        .then(datos=>{
            if(datos.funciona){
                alert("¡Videojuego comprado con éxito!");
                
                divVideojuegoListaValido.remove();
                
                actualizarSaldo();
            } else {
                alert("Error: "+datos.error);
            }
        });
    });

    divVideojuegoListaValido.appendChild(botonComprar);

    divVideojuegos.appendChild(divVideojuegoListaValido);
});
}

// Fetch inicial carga todos los videojuegos
fetch('Controladores/listaVideojuegos.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
        genero: 'Todos'
    })
})
.then(response => response.json())
.then(datos => {
    if(datos.funciona){
        mostrarVideojuegos(datos.videojuegos);
    }
});

// Seleccionar boton configuracion
const sbotonConfig=document.querySelector("#botonConfig");

// Evento Vista configuracion
sbotonConfig.addEventListener("click",()=>{
    divCabecera.remove();
    divVideojuegos.remove();

    const divConfig=document.createElement("div");
    divConfig.classList.add("divConfig");

    // Elementos vista configuracion

    const botonCV=document.createElement("button");
    botonCV.id="botonCV";
    botonCV.textContent="Poner videojuego a la venta";

    const botonVDC=document.createElement("button");
    botonVDC.id="botonVDC";
    botonVDC.textContent="Ver datos usuario";

    divConfig.appendChild(botonCV);
    divConfig.appendChild(botonVDC);

    body.appendChild(divConfig);

    // Evento vista poner videojuego a la venta
    const sbotonCV=document.querySelector("#botonCV");

    sbotonCV.addEventListener("click", ()=>{
        divConfig.remove();

        const divCV=document.createElement("div");
        divCV.classList.add("divCV");

        // Elementos vista poner videojuego a la venta

        const labelTitulo=document.createElement("label");
        labelTitulo.textContent="Titulo";

        const inputTitulo=document.createElement("input");
        inputTitulo.id="inputTitulo";
        inputTitulo.type="text";

        const labelDescripcion=document.createElement("label");
        labelDescripcion.textContent="Descripcion: ";

        const textAreaDescripcion=document.createElement("textarea");
        textAreaDescripcion.id="textAreaDescripcion";

        const labelPrecio=document.createElement("label");
        labelPrecio.textContent="Precio: ";

        const inputPrecio=document.createElement("input");
        inputPrecio.id="inputPrecio";
        inputPrecio.type="number";

        const labelGenero=document.createElement("label");
        labelGenero.textContent="Genero: ";

        const selectGenero=document.createElement("select");
        selectGenero.id="selectGenero";

        fetch('Controladores/listaGenero.php')
        .then(response=>response.json())
        .then(datos=>{
            if(datos.funciona){
                datos.generos.forEach(genero=>{
                    const opcion=document.createElement("option");
                    opcion.value=genero.nombre_genero;
                    opcion.textContent=genero.nombre_genero;
                    selectGenero.appendChild(opcion);
                })
            }
            else{

            }
        }) // Fin fetch lista genero
        
        const labelImagen=document.createElement("label");
        labelImagen.textContent="Imagen: ";

        const inputImagen=document.createElement("input");
        inputImagen.id="inputImagen";
        inputImagen.type="text";

        const labelPlataforma=document.createElement("label");
        labelPlataforma.textContent="Plataforma: ";

        const inputPlataforma=document.createElement("input");
        inputPlataforma.id="inputPlataforma";
        inputPlataforma.type="text";

        const botonPV=document.createElement("button");
        botonPV.id="botonPV";
        botonPV.textContent="Solicitar venta";

        divCV.appendChild(labelTitulo);
        divCV.appendChild(inputTitulo);

        divCV.appendChild(labelDescripcion);
        divCV.appendChild(textAreaDescripcion);

        divCV.appendChild(labelPrecio);
        divCV.appendChild(inputPrecio);

        divCV.appendChild(labelGenero);
        divCV.appendChild(selectGenero);

        divCV.appendChild(labelImagen);
        divCV.appendChild(inputImagen);

        divCV.appendChild(labelPlataforma);
        divCV.appendChild(inputPlataforma);

        divCV.appendChild(botonPV);

        body.appendChild(divCV);

        // Seleccionar boton Solicitar venta
        const sbotonPV=document.querySelector("#botonPV");

        sbotonPV.addEventListener("click", ()=>{
            
            const valorTitulo=document.getElementById("inputTitulo").value;
            const valorDescripcion=document.getElementById("textAreaDescripcion").value;
            const valorPrecio=document.getElementById("inputPrecio").value;
            const valorGenero=document.getElementById("selectGenero").value;
            const valorImagen=document.getElementById("inputImagen").value;
            const valorPlataforma=document.getElementById("inputPlataforma").value;

            const opciones={
                method:'POST',
                headers:{'Content-Type':'application/json'},
                body:JSON.stringify({
                    titulo_videojuego:valorTitulo,
                    descripcion_videojuego:valorDescripcion,
                    precio_videojuego:valorPrecio,
                    genero_videojuego:valorGenero,
                    imagen_videojuego:valorImagen,
                    plataforma_videojuego:valorPlataforma
                })
            }

            fetch('Controladores/altaVideojuego.php', opciones)
            .then(response=>response.json())
            .then(datos=>{
                if(datos.funciona){
                    alert("Solicitar venta enviado");
                }
                else{
                    alert("Error al enviar venta")
                }
            }) // fin fectch alta videojuego
        })

    })


    // Evento vista datos del usuario
    const sbotonVDC=document.querySelector("#botonVDC");

    sbotonVDC.addEventListener("click", ()=>{
        divConfig.remove();

        const divDatos=document.createElement("div");
        divDatos.classList.add("divCV");

        fetch('Controladores/obtenerDatosUsuario.php')
        .then(response=>response.json())
        .then(datos=>{
            if(datos.funciona){

                const labelNombre=document.createElement("label");
                labelNombre.textContent="Nombre de usuario";
                const pNombre=document.createElement("p");
                pNombre.classList.add("dato-valor");
                pNombre.textContent=datos.nombre_usuario;

                const labelGmail=document.createElement("label");
                labelGmail.textContent="Gmail";
                const pGmail=document.createElement("p");
                pGmail.classList.add("dato-valor");
                pGmail.textContent=datos.gmail;

                const labelSaldo=document.createElement("label");
                labelSaldo.textContent="Saldo";
                const pSaldo=document.createElement("p");
                pSaldo.classList.add("dato-valor", "dato-saldo");
                pSaldo.textContent=datos.saldo+"€";

                const labelComprados=document.createElement("label");
                labelComprados.textContent="Productos comprados";
                const pComprados=document.createElement("p");
                pComprados.classList.add("dato-valor");
                pComprados.textContent=datos.productos_comprados;

                const labelVendidos=document.createElement("label");
                labelVendidos.textContent="Productos vendidos";
                const pVendidos=document.createElement("p");
                pVendidos.classList.add("dato-valor");
                pVendidos.textContent=datos.productos_vendidos;

                const labelRol=document.createElement("label");
                labelRol.textContent="Rol";
                const pRol=document.createElement("p");
                pRol.classList.add("dato-valor");
                pRol.textContent=datos.rol;

                divDatos.appendChild(labelNombre);
                divDatos.appendChild(pNombre);

                divDatos.appendChild(labelGmail);
                divDatos.appendChild(pGmail);

                divDatos.appendChild(labelSaldo);
                divDatos.appendChild(pSaldo);

                divDatos.appendChild(labelComprados);
                divDatos.appendChild(pComprados);

                divDatos.appendChild(labelVendidos);
                divDatos.appendChild(pVendidos);

                divDatos.appendChild(labelRol);
                divDatos.appendChild(pRol);

            } else {
                
                alert("Error al cargar los datos: "+datos.error);
            }
        });

        body.appendChild(divDatos);
    });

}) // evento vista configuracion




























// Vista pie de pagina

const divPiePagina=document.createElement("div");