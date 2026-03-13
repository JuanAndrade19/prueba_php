<?php
include_once ("modelo/usuarios.php");

class ControladorUsuario {
    private $usuario;

    public function __construct() {
        $this->usuario = new miUsuario();
    }

    public function listar() {
        return $this->usuario->listar();
    }

    public function obtener($id) {
        return $this->usuario->obtenerPorId($id);
    }

    public function actualizar($id, $data) {
        return $this->usuario->actualizar($id, $data);
    }

    public function eliminar($id) {
        return $this->usuario->eliminar($id);
    }

    public function getLastError() {
        return $this->usuario->getLastError();
    }

    public function crear($cedula, $nombre, $apellido, $correo, $direccion, $telefono, $numero_ficha, $contrasena) {
        $this->usuario->set("cedula", $cedula);
        $this->usuario->set("nombre", $nombre);
        $this->usuario->set("apellido", $apellido);
        $this->usuario->set("correo", $correo);
        $this->usuario->set("direccion", $direccion);
        $this->usuario->set("telefono", $telefono);
        $this->usuario->set("numero_ficha", $numero_ficha);
        $this->usuario->set("contrasena", $contrasena);

        $resultado = $this->usuario->crear();
        return $resultado;
    }

    public function editar($id,$nombre,$apellido,$cedula,$correo,$direccion,$telefono,$numero_ficha,$contrasena){

        $this->usuario->set('id', $id);
        $this->usuario->set('cedula', $cedula);
        $this->usuario->set('nombre', $nombre);
        $this->usuario->set('apellido', $apellido);
        $this->usuario->set('correo', $correo);
        $this->usuario->set('direccion', $direccion);
        $this->usuario->set('telefono', $telefono);
        $this->usuario->set('numero_ficha', $numero_ficha);
        $this->usuario->set('contrasena', $contrasena);

        $resultado = $this->usuario->editar();  
        return $resultado;
    }

}