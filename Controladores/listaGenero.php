<?php

session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

try{
    $bbdd=new Conectar();
    $resultado=$bbdd->listaGenero();
    $bbdd->cerrar_conexion();

    echo json_encode([
        'funciona'=>true,
        'generos'=>$resultado
    ]);
}catch(Exception $error){
    echo json_encode([
        'funciona'=>false,
        'error'=>$error->getMessage()
    ]);
}