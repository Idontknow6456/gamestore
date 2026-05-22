<?php
class Usuario {
    private $nombre_usuario;
    private $gmail;
    private $clave;
    private $rol;
    private $productos_vendidos;
    private $productos_comprados;
    private $saldo_usuario;
    

    public function __construct($nombre_usuario, $gmail, $clave, $rol, $productos_vendidos, $productos_comprados, $saldo) {
        $this->nombre_usuario = $nombre_usuario;
        $this->gmail = $gmail;
        $this->clave = $clave;
        $this->rol = $rol;
        $this->productos_vendidos = $productos_vendidos;
        $this->productos_comprados = $productos_comprados;
        $this->saldo_usuario = $saldo;
    }

    
    

    public function getNombreUsuario() {
        return $this->nombre_usuario;
    }

    public function getGmail() {
        return $this->gmail;
    }

    public function getClave() {
        return $this->clave;
    }

    public function getRol() {
        return $this->rol;
    }

    public function getProductosVendidos() {
        return $this->productos_vendidos;
    }

    public function getProductosComprados() {
        return $this->productos_comprados;
    }

    public function getSaldo() {
        return $this->saldo_usuario;
    }
}
?>