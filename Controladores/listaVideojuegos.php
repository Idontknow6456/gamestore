<?php
session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

try {
    $datos=json_decode(file_get_contents('php://input'), true);

    $genero=isset($datos['genero']) ? $datos['genero'] : 'Todos';

    $bbdd=new Conectar();

    if($genero !== 'Todos'){
        $resultado=$bbdd->listaVideojuegosValidosPorGenero($genero);
    } else {
        $resultado=$bbdd->listaVideojuegosValidos();
    }

    $bbdd->cerrar_conexion();

    echo json_encode([
        'funciona'=>true,
        'videojuegos'=>$resultado
    ]);
} catch(Exception $error){
    echo json_encode([
        'funciona'=>false,
        'error'=>$error->getMessage()
    ]);
}