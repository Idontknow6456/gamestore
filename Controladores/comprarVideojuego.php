<?php
session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

try {
    $datos = json_decode(file_get_contents('php://input'), true);
    $id_videojuego = (int)$datos['id_videojuego'];
    $gmail_comprador = $_SESSION['gmail'];

    $bbdd = new Conectar();
    $resultado = $bbdd->comprarVideojuego($id_videojuego, $gmail_comprador);
    $bbdd->cerrar_conexion();

    echo json_encode($resultado);
} catch(Exception $error){
    echo json_encode([
        'funciona' => false,
        'error' => $error->getMessage()
    ]);
}

