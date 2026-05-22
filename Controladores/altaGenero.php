<?php

session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

$conexion=new Conectar();

try{
    $datos=json_decode(file_get_contents('php://input'),true);

    $nombre=$datos['nombre_genero'];

    $bbdd=new Conectar();
    $bbdd->altaGenero($nombre);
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