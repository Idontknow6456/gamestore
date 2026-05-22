<?php

session_start();
header('Content-Type: application/json');

// Importar Modelos necesarios
include_once '../Modelos/Conectar.php';
include_once '../Modelos/Usuario.php';

try{
    $datos=json_decode(file_get_contents('php://input'),true);

    $nombre_usuario=$datos['nombre_usuario'];
    $gmail=$datos['gmail'];
    $contrasena = password_hash($datos['contrasena'], PASSWORD_DEFAULT);

    $bbdd=new Conectar();

    $usuario=new Usuario($nombre_usuario,$gmail,$contrasena,'Normal',0,0,100);

    $bbdd->registrarUsuario($usuario);
    
    $bbdd->cerrar_conexion();

    echo json_encode([
        'funciona'=>true
    ]);
}
catch(Exception $error){
    echo json_encode([
        'funciona'=>false,
        'error'=>$error->getMessage()
    ]);
}

?>