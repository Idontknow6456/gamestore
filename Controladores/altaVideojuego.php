<?php
session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';
include_once '../Modelos/Videojuego.php';

try{
    $datos=json_decode(file_get_contents('php://input'),true);

    $titulo=$datos['titulo_videojuego'];
    $descripcion=$datos['descripcion_videojuego'];
    $precio=(int)$datos['precio_videojuego'];
    $genero=$datos['genero_videojuego'];
    $gmail=$_SESSION['gmail'];
    $imagen=$datos['imagen_videojuego'];
    $plataforma=$datos['plataforma_videojuego'];
    
    $bbdd=new Conectar();

    $videojuego=new videojuego(null,$titulo,$descripcion,$precio,$genero,$gmail,$imagen,$plataforma,'No validado');


    $bbdd->altaVideojuego($videojuego);

    $bbdd->cerrar_conexion();

    echo json_encode([
        'funciona'=>true
    ]);


}catch(Exception $error){
    echo json_encode([
        'funciona'=>false,
        'error'=>$error->getMessage()
    ]);
}

?>

