// Seleccionar cuerpo
const body=document.querySelector("body");

// Div Botones Iniciar Sesion - Crear Usuario

const divBotonesIS_CU=document.createElement("div");
divBotonesIS_CU.id="divBotonesIS_CU";

// Boton Inicio de sesion

const botonIS=document.createElement("button");
botonIS.id="botonIS";
botonIS.textContent="Iniciar Sesion";

// Boton Crear Usuario

const botonCU=document.createElement("button");
botonCU.id="botonCU";
botonCU.textContent="Crear usuario";

// Asignar botones IS y CU al divBotonesIS_CU

divBotonesIS_CU.appendChild(botonIS);
divBotonesIS_CU.appendChild(botonCU);

// Asignar divBotonesIS_CU al body

body.appendChild(divBotonesIS_CU);

// Evento Click Boton CU

const sBotonCU=document.querySelector("#botonCU");

sBotonCU.addEventListener("click", ()=>{

    // Remueve Vista Botones IS - CU
    divBotonesIS_CU.remove();

    // Div Vista Crear Usuario
    const divCU=document.createElement("div");
    divCU.classList.add("divFormulario");

    // Elementos vista Crear usuario
    
    const labelNombreIS=document.createElement("label");
    labelNombreIS.textContent="Nombre de usuario:";

    const inputNombreIS=document.createElement("input");
    inputNombreIS.id="inputNombreIS";
    inputNombreIS.type="text";

    const labelGmailCU=document.createElement("label");
    labelGmailCU.textContent="Gmail: ";

    const inputGmailCU=document.createElement("input");
    inputGmailCU.id="inputGmailCU";
    inputGmailCU.type="text";

    const labelContrasenaCU=document.createElement("label");
    labelContrasenaCU.textContent="Contraseña: ";

    const inputContrasenaCU=document.createElement("input");
    inputContrasenaCU.id="inputContrasenaCU";
    inputContrasenaCU.type="password";

    // Crear Boton Accion Crear Usuario

    const botonCU_A=document.createElement("button");
    botonCU_A.id="botonCU_A";
    botonCU_A.textContent="Registrar usuario";

    

    // Asignar elementos a la vista de Crear Usuario
    
    divCU.appendChild(labelNombreIS);
    divCU.appendChild(inputNombreIS);

    divCU.appendChild(labelGmailCU);
    divCU.appendChild(inputGmailCU);

    divCU.appendChild(labelContrasenaCU);
    divCU.appendChild(inputContrasenaCU);

    divCU.appendChild(botonCU_A);

    body.appendChild(divCU);

    // Seleccionar Boton Accion Crear Usuario
    const sbotonCU_A=document.querySelector("#botonCU_A");


    // Evento crear Usuario
    sbotonCU_A.addEventListener("click", ()=>{
        const valorNombreUsuario=document.getElementById("inputNombreIS").value;
        const valorGmailCU=document.getElementById("inputGmailCU").value;
        const valorcontrasena=document.getElementById("inputContrasenaCU").value;

        

        const opciones={
            method: 'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({
                nombre_usuario:valorNombreUsuario,
                gmail:valorGmailCU,
                contrasena:valorcontrasena
            })
        } // Fin opciones

        // Fetch Crear Usuario
        fetch('Controladores/crear_usuario.php', opciones)
        .then(response=>response.json())
        .then(datos=>{
            if(datos.funciona){
                alert("Accion de crear usuario exitosa");
            }
            else{
                alert("Error Crear Usuarios: ",datos.error);
            }
        }) // Fin Fetch Crear Usuario

    }) // Fin Botton Evento Crear Usuario

}) // Fin Boton Crear Usuario

// Seleccionar Boton Iniciar Sesion
const sBotonIS=document.querySelector("#botonIS");

// Evento Click boton IS
sBotonIS.addEventListener("click", ()=>{
    divBotonesIS_CU.remove();

    // Crear Div Vista Iniciar Sesion
    const divIS=document.createElement("div");
    divIS.classList.add("divFormulario")

    // Elementos de iniciar sesion

    const labelGmailIS=document.createElement("label");
    labelGmailIS.textContent="Gmail: ";

    const inputGmailIS=document.createElement("input");
    inputGmailIS.id="inputGmailIS";
    inputGmailIS.type="text";

    const labelContrasenaIS=document.createElement("label");
    labelContrasenaIS.textContent="Contraseña: ";

    const inputContrasenaIS=document.createElement("input");
    inputContrasenaIS.id="inputContrasenaIS";
    inputContrasenaIS.type="password";

    // Crear boton Accion Iniciar Sesion

    const botonIS_A=document.createElement("button");
    botonIS_A.id="botonIS_A";
    botonIS_A.textContent="Iniciar Sesion";

    // Añadir elementos a Div Vista Iniciar Sesion



    divIS.appendChild(labelGmailIS);
    divIS.appendChild(inputGmailIS);

    divIS.appendChild(labelContrasenaIS);
    divIS.appendChild(inputContrasenaIS);

    divIS.appendChild(botonIS_A);

    body.appendChild(divIS);
    
    // Seleccionar botonIS_A
    const sbotonIS_A=document.querySelector("#botonIS_A");

    // Evento Accion Iniciar Sesion
    sbotonIS_A.addEventListener("click", () =>{
        
        
        const valorGmailIS=document.getElementById("inputGmailIS").value;
        const valorContrasenaIS=document.getElementById("inputContrasenaIS").value;

        // console.log(valorGmailIS, valorContrasenaIS); Funciona

        const opciones={
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({
                
                gmail:valorGmailIS,
                contrasena:valorContrasenaIS
            })
        }

        // Fetch Iniciar Sesion
        fetch('Controladores/iniciar_sesion.php', opciones)
        .then(response=>response.json())
        .then(datos=>{
            if(datos.funciona){
                console.log("Accion de iniciar sesion exitosa");
                
                // Redireccion basada en el rol
                if(datos.rol === "Administrador"){
                    window.location.href="usuario_administrador.php";
                    console.log("Rol recibido:", datos.rol);
                } else if(datos.rol === "Normal"){
                    window.location.href="usuario_normal.php";
                    console.log("Rol recibido:", datos.rol);
                }
            }
            else{
                console.log("Error Iniciar sesion: ",datos.error);
            }
        }) // Fin Fetch Iniciar Sesion
    }) // Fin Boton Evento Iniciar Sesion
}) // Fin Boton Iniciar Sesion

