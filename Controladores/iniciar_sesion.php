<?php

session_start();

header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

try{
    $datos=json_decode(file_get_contents('php://input'),true);
    $gmail=$datos['gmail'];
    $contrasena=$datos['contrasena'];

    $bbdd=new Conectar();
    $resultado=$bbdd->iniciar_sesion($gmail,$contrasena);
    $bbdd->cerrar_conexion();

    if($resultado['funciona']){
        $_SESSION['rol']=$resultado['rol'];
        $_SESSION['gmail']=$resultado['gmail'];
    }

    echo json_encode($resultado);
}
catch(Exception $error){
    echo json_encode([
        'funciona'=>false,
        'error'=>$error->getMessage()
    ]);
}


?>