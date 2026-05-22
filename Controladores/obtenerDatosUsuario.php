<?php
session_start();
header('Content-Type: application/json');

include_once '../Modelos/Conectar.php';

try {
    $gmail=$_SESSION['gmail'];

    $bbdd=new Conectar();
    $datos=$bbdd->obtenerDatosUsuario($gmail);
    $bbdd->cerrar_conexion();

    echo json_encode([
        'funciona'=>true,
        'nombre_usuario'=>$datos['nombre_usuario'],
        'gmail'=>$datos['gmail'],
        'saldo'=>$datos['saldo'],
        'productos_comprados'=>$datos['productos_comprados'],
        'productos_vendidos'=>$datos['productos_vendidos'],
        'rol'=>$datos['rol']
    ]);
} catch(Exception $error){
    echo json_encode([
        'funciona' => false,
        'error'    => $error->getMessage()
    ]);
}

?>