<?php

include_once 'connection.php';

class miUsuario{

    /******************
    Atributos de la clase Usuario
    ******************/
    private $id;
    private $cedula;
    private $nombre;
    private $apellido;
    private $correo;
    private $telefono;
    private $direccion;
    private $numero_ficha;

    private $con;


    /******************
    Métodos de la clase Usuario
    ******************/

    public function __construct() {
        $this->con = new conexion();
    }//fin del contador

    public function listar() {
        $sql = "SELECT * FROM usuarios";
        $resultado = $this->con->consultaRetorno($sql);
        
    }

}//fin de la clase miUsuario

$miUsuarios = new miUsuario();
$miUsuarios->listar();

?>