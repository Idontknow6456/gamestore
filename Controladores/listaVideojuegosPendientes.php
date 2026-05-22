<?php

session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

try{
    $bbdd=new Conectar();
    $resultado=$bbdd->listaVideojuegosNoValidados();
    $bbdd->cerrar_conexion();

    echo json_encode([
        'funciona'=>true,
        'videojuegos'=>$resultado
    ]);
}catch(Exception $error){
    echo json_encode([
        'funciona'=>false,
        'error'=>$error->getMessage()
    ]);
}