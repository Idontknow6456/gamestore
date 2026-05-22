<?php

class Conectar{
    private $host;
    private $usuario;
    private $contrasena;
    private $bbdd;
    private $conexion;

    public function __construct(){
        $this->host='localhost';
        $this->usuario='root';
        $this->contrasena='';
        $this->bbdd='proyecto_web_videojuegos';

        $this->conexion=new mysqli(
            $this->host,
            $this->usuario,
            $this->contrasena,
            $this->bbdd
        );

        // Comprobar conexion
        $numero_error=$this->conexion->connect_errno;

        if($numero_error!=0){
            throw new Exception('No se puede conectar a la base de datos');
        }
    }

    public function cerrar_conexion(){
        $this->conexion->close();
    }

    // Funciones base de datos

    // Funcion Registrar usuarios
    public function registrarUsuario($usuario){
    $orden = "INSERT INTO usuario 
    (nombre_usuario, gmail, clave, rol, productos_vendidos, productos_comprados, saldo)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $sql = $this->conexion->prepare($orden);

    if(!$sql){
        return [
            'funciona' => false,
            'error' => 'Error al preparar la consulta'
        ];
    }

    $nombre = $usuario->getNombreUsuario();
    $gmail = $usuario->getGmail();
    $clave = $usuario->getClave();
    $rol = $usuario->getRol();
    $productos_vendidos = $usuario->getProductosVendidos();
    $productos_comprados = $usuario->getProductosComprados();
    $saldo = $usuario->getSaldo();

    // ✔ 7 variables → 7 tipos correctos
    $sql->bind_param("ssssiii",$nombre,$gmail,$clave,$rol,$productos_vendidos,$productos_comprados,$saldo);

    $sql->execute();

    if($sql->affected_rows > 0){
        return [
            'funciona' => true
        ];
    } else {
        return [
            'funciona' => false,
            'error' => 'No se ha podido registrar el usuario'
        ];
    }
    }
    
    // Funcion Iniciar Sesion
    public function iniciar_sesion($gmail,$contrasena){
        $orden="SELECT * FROM usuario WHERE gmail = ?";

        $sql=$this->conexion->prepare($orden);
        $sql->bind_param("s", $gmail);
        $sql->execute();

        $resultado=$sql->get_result();

        if($resultado->num_rows > 0){
            $fila=$resultado->fetch_assoc();

            if(password_verify($contrasena, $fila['clave'])){
                return([
                    'funciona'=>true,
                    'gmail'=>$fila['gmail'],
                    'rol'=>$fila['rol']
                ]);
            }
            else{
                return([
                    'funciona' => false,
                    'error' => 'contrasena incorrecta'
                ]);
            }
        }
        else{
            return([
                'funciona'=>false,
                'error'=>'Gmail no registrado'
            ]);
        }
    } // Fin funcion iniciar sesion

    // Funcion Alta genero
    public function altaGenero($genero){
        $orden="INSERT INTO genero (nombre_genero) values (?)";

        $sql=$this->conexion->prepare($orden);
        $sql->bind_param("s", $genero);
        $sql->execute();

        if($sql->affected_rows > 0){
            return ([
                'funciona'=>true
            ]);
        }
        else{
            return ([
                'funciona'=>false,
                'error' => 'No se ha podido añadir el género'
            ]);
        }
    }

    // Funcion Alta configuracion
    public function altaConfiguracion($gmail, $color_fondo){
        $orden="INSERT INTO configuracion (color_fondo,gmail) VALUES(?,?)";

        $sql=$this->conexion->prepare($orden);
        $sql->bind_param("ss", $color_fondo, $gmail);
        $sql->execute();

        $resultado=$sql->get_result();

        if($resultado->num_rows > 0){
            return ([
                'funciona'=>true
            ]);
        }
        else{
            return ([
                'funciona'=>false,
                'error' => 'No se ha podido añadir la configuración'
            ]);
        }
    }

    // Funcion lista genero
    public function listaGenero(){
        $orden="SELECT * FROM genero";

        $sql=$this->conexion->prepare($orden);
        $sql->execute();
        $resultado=$sql->get_result();

        $lista_generos=[];
        while($fila=$resultado->fetch_assoc()){
            $lista_generos[]=$fila;
        }
        return $lista_generos;
    }

    // Funcion obtener color por gmail
    public function obtenerColorPorGmail($gmail){
        $orden="SELECT color_fondo FROM configuracion WHERE gmail = ?";

        $sql=$this->conexion->prepare($orden);
        $sql->bind_param("s",$gmail);
        $sql->execute();
        

        $resultado=$sql->get_result();

        if($resultado->num_rows > 0){
            $fila=$resultado->fetch_assoc();
            return $fila['color_fondo'];
        }
        return null;
    }

    // Lista videojuegos no validados
    public function listaVideojuegosNoValidados(){
        $orden="SELECT * FROM videojuego WHERE estado = 'No validado'";

        $sql=$this->conexion->prepare($orden);
        $sql->execute();

        $resultado=$sql->get_result();

        $lista_videojuegos=[];
        while($fila=$resultado->fetch_assoc()){
            $lista_videojuegos[]=$fila;
        }
        return $lista_videojuegos;
    }


    // Funcion alta videojuego
    public function altaVideojuego($videojuego){
        $orden="INSERT INTO videojuego(titulo_videojuego,descripcion,precio,genero,gmail_usuario,imagen,plataforma,estado)VALUES(?,?,?,?,?,?,?,?)";

        $sql=$this->conexion->prepare($orden);

        if(!$sql){
            return [
                'funciona'=>false,
                'error'=>"Error al insertar videojuego"

            ];
        }

        $titulo=$videojuego->getTitulo_Videojuego();
        $descripcion=$videojuego->getDescripcion_Videojuego();
        $precio=$videojuego->getPrecio_Videojuego();
        $genero=$videojuego->getGenero_Videojuego();
        $gmail=$videojuego->getGmail_Usuario_Vendedor();
        $imagen=$videojuego->getImagen_Videojuego();
        $plataforma=$videojuego->getPlataforma();
        $estado=$videojuego->getEstado();

        $sql->bind_param("ssdsssss", $titulo,$descripcion,$precio,$genero,$gmail,$imagen,$plataforma,$estado);

        $sql->execute();

        if($sql->affected_rows > 0){
            return[
                'funciona'=>true
            ];
        }
        else{
            return[
                'funciona'=>false,
                'error'=>'No se ha podido registrar videojuego'
            ];
        }


    }

    // Funcion lista videojuego valido
    public function listaVideojuegosValidos(){
        $orden = "SELECT * FROM videojuego WHERE estado = 'Valido'";
        
        $sql = $this->conexion->prepare($orden);
        $sql->execute();
        
        $resultado = $sql->get_result();
        
        $lista_videojuegos = [];
        while($fila = $resultado->fetch_assoc()){
        $lista_videojuegos[] = $fila;
        }
        return $lista_videojuegos;
    }

    // Funcion para ver lista videojuegos validos
    public function listaVideojuegosValidosPorGenero($genero){
        $orden = "SELECT * FROM videojuego WHERE estado = 'Valido' AND genero = ?";
        $sql = $this->conexion->prepare($orden);
        $sql->bind_param("s", $genero);

        $sql->execute();
        $resultado = $sql->get_result();

        $lista_videojuegos = [];
        while($fila = $resultado->fetch_assoc()){
        $lista_videojuegos[] = $fila;
        }
        return $lista_videojuegos;
    }

    // Funcion validar videojuego para que se vea en la tienda
    public function validarVideojuego($id){
    $orden = "UPDATE videojuego SET estado = 'Valido' WHERE id = ?";

    $sql = $this->conexion->prepare($orden);

    $sql->bind_param("i", $id);
    $sql->execute();

    if($sql->affected_rows > 0){
        return ['funciona' => true];
    } else {
        return ['funciona' => false, 'error' => 'No se ha podido validar el videojuego'];
    }
}

// Funcion para obtener los datos del usuario
public function obtenerDatosUsuario($gmail){
    $orden = "SELECT nombre_usuario, gmail, saldo, productos_comprados, productos_vendidos, rol FROM usuario WHERE gmail = ?";
    
    $sql = $this->conexion->prepare($orden);
    
    $sql->bind_param("s", $gmail);
    $sql->execute();
    
    $resultado = $sql->get_result();
    
    return $resultado->fetch_assoc();
}

// Funcion para obtener el saldo
public function obtenerSaldo($gmail){
    $orden = "SELECT saldo FROM usuario WHERE gmail = ?";
    
    $sql = $this->conexion->prepare($orden);
    
    $sql->bind_param("s", $gmail);
    $sql->execute();
    
    $resultado = $sql->get_result();
    
    $fila = $resultado->fetch_assoc();
    
    return (int)$fila['saldo'];
}

// Funcion para que se refleje en la base de datos numero de productos que ha comprado
private function registrarCompra($gmail){
    $orden = "UPDATE usuario SET productos_comprados = productos_comprados + 1 WHERE gmail = ?";
    
    $sql = $this->conexion->prepare($orden);
    
    if(!$sql) return false;
    
    $sql->bind_param("s", $gmail);
    $sql->execute();
    
    return $sql->affected_rows > 0;
}

// Funcion para que se refleje en la base de datos numero de productos que ha comprado
private function registrarVenta($gmail){
    $orden = "UPDATE usuario SET productos_vendidos = productos_vendidos + 1 WHERE gmail = ?";
    $sql = $this->conexion->prepare($orden);
    if(!$sql) return false;
    $sql->bind_param("s", $gmail);
    $sql->execute();
    return $sql->affected_rows > 0;
}

// Funcion para obtener datos de videojuego
private function obtenerVideojuego($id){
    $orden = "SELECT id, precio, gmail_usuario, estado FROM videojuego WHERE id = ?";
    $sql = $this->conexion->prepare($orden);
    if(!$sql) return null;
    $sql->bind_param("i", $id);
    $sql->execute();
    $resultado = $sql->get_result();
    return $resultado->fetch_assoc();
}

// 
private function restarSaldo($gmail, $cantidad){
    $orden = "UPDATE usuario SET saldo = saldo - ? WHERE gmail = ?";
    $sql = $this->conexion->prepare($orden);
    if(!$sql) return false;
    $sql->bind_param("is", $cantidad, $gmail);
    $sql->execute();
    return $sql->affected_rows > 0;
}

// ── Sumar saldo al vendedor ────────────────────────────────────────────
private function sumarSaldo($gmail, $cantidad){
    $orden = "UPDATE usuario SET saldo = saldo + ? WHERE gmail = ?";
    $sql = $this->conexion->prepare($orden);
    if(!$sql) return false;
    $sql->bind_param("is", $cantidad, $gmail);
    $sql->execute();
    return $sql->affected_rows > 0;
}

// ── Marcar videojuego como Comprado ───────────────────────────────────
private function marcarComoComprado($id){
    $orden = "UPDATE videojuego SET estado = 'Comprado' WHERE id = ?";
    $sql = $this->conexion->prepare($orden);
    if(!$sql) return false;
    $sql->bind_param("i", $id);
    $sql->execute();
    return $sql->affected_rows > 0;
}

// ── Comprar videojuego (orquesta las funciones anteriores) ─────────────
public function comprarVideojuego($id_videojuego, $gmail_comprador){

    // 1. Obtener datos del videojuego
    $videojuego = $this->obtenerVideojuego($id_videojuego);
    if(!$videojuego){
        return ['funciona' => false, 'error' => 'Videojuego no encontrado'];
    }

    // 2. Comprobar que sigue disponible
    if($videojuego['estado'] !== 'Valido'){
        return ['funciona' => false, 'error' => 'Este videojuego no está disponible para comprar'];
    }

    $precio         = (int)$videojuego['precio'];
    $gmail_vendedor = $videojuego['gmail_usuario'];

    // 3. Comprobar que no es su propio juego
    if($gmail_comprador === $gmail_vendedor){
        return ['funciona' => false, 'error' => 'No puedes comprar tu propio juego'];
    }

    // 4. Comprobar saldo suficiente
    $saldo = $this->obtenerSaldo($gmail_comprador); // devuelve int
    if($saldo < $precio){
        return ['funciona' => false, 'error' => 'Saldo insuficiente. Tienes '.$saldo.'€ y el juego cuesta '.$precio.'€'];
    }

    // 5. Descontar saldo al comprador
    if(!$this->restarSaldo($gmail_comprador, $precio)){
        return ['funciona' => false, 'error' => 'Error al descontar saldo al comprador'];
    }

    // 6. Ingresar saldo al vendedor
    $this->sumarSaldo($gmail_vendedor, $precio);

    // 7. Registrar compra y venta en los usuarios
    $this->registrarCompra($gmail_comprador);
    $this->registrarVenta($gmail_vendedor);

    // 9. Marcar videojuego como Comprado
    if(!$this->marcarComoComprado($id_videojuego)){
        return ['funciona' => false, 'error' => 'Error al marcar el videojuego como comprado'];
    }

    return ['funciona' => true];
}

// Funcion añadir saldo al usuario
    public function añadirSaldo($gmail, $cantidad){
    $orden = "UPDATE usuario SET saldo = saldo + ? WHERE gmail = ?";
    
    $sql = $this->conexion->prepare($orden);
    
    $sql->bind_param("is", $cantidad, $gmail);
    
    $sql->execute();

    if($sql->affected_rows > 0){
        return ['funciona' => true];
    } else {
        return ['funciona' => false, 'error' => 'Error al añadir saldo'];
    }
}




} 

?>