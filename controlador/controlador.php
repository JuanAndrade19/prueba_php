<?php
include_once ("modelo/usuarios.php");

class ControladorUsuario {
    private $usuario;

    public function __construct() {
        $this->usuario = new miUsuario();
    }

    public function listar(){
        $listar = $this->usuario->listar();
        return $listar;
    }


}