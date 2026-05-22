<?php

class Videojuego{
    private $id_videojuego;
    private $titulo_videojuego;
    private $descripcion_videojuego;
    private $precio_videojuego;
    private $genero_videojuego;
    private $gmail_usuario_vendedor;
    private $imagen_videojuego;
    private $plataforma_videojuego;
    private $estado_videojuego;

    public function __construct($id,$titulo,$descripcion,$precio,$genero,$gmail,$imagen,$plataforma,$estado){
        $this->id_videojuego=$id;
        $this->titulo_videojuego=$titulo;
        $this->descripcion_videojuego=$descripcion;
        $this->precio_videojuego=$precio;
        $this->genero_videojuego=$genero;
        $this->gmail_usuario_vendedor=$gmail;
        $this->imagen_videojuego=$imagen;
        $this->plataforma_videojuego=$plataforma;
        $this->estado_videojuego=$estado;
    }



    public function getId_Videojuego(){
        return $this->id_videojuego;
    }

    public function getTitulo_Videojuego(){
        return $this->titulo_videojuego;
    }

    public function getDescripcion_Videojuego(){
        return $this->descripcion_videojuego;
    }

    public function getPrecio_Videojuego(){
        return $this->precio_videojuego;
    }

    public function getGenero_Videojuego(){
        return $this->genero_videojuego;
    }

    public function getGmail_Usuario_Vendedor(){
        return $this->gmail_usuario_vendedor;
    }

    public function getImagen_Videojuego(){
        return $this->imagen_videojuego;
    }

    public function getPlataforma(){
        return $this->plataforma_videojuego;
    }

    public function getEstado(){
        return $this->estado_videojuego;
    }

    
}




?>






