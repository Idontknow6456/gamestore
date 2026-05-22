<?php
session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

try {
    $gmail = $_SESSION['gmail'];

    $bbdd = new Conectar();
    $saldo = $bbdd->obtenerSaldo($gmail);
    $bbdd->cerrar_conexion();

    echo json_encode([
        'funciona' => true,
        'saldo' => $saldo
    ]);
} catch(Exception $error){
    echo json_encode([
        'funciona' => false,
        'error' => $error->getMessage()
    ]);
}
