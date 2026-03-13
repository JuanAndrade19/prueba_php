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
    private $contrasena;

    private $con;
    private $lastError;


    /******************
    Métodos de la clase Usuario
    ******************/

    public function __construct() {
        $this->con = new conexion();
    }//fin del contador

    public function listar() {
        // La tabla se llama "usuario" en el script SQL de ejemplo.
        $sql = "SELECT * FROM usuario";
        $resultado = $this->con->consultaRetorno($sql);

        if ($resultado === false) {
            $this->lastError = $this->con->getLastError() ?: mysqli_error($this->con->getLink());
        }

        return $resultado;
    }

    public function obtenerPorId($id) {
        $id = intval($id);
        $sql = "SELECT * FROM usuario WHERE id = ?";
        $link = $this->con->getLink();
        $stmt = mysqli_prepare($link, $sql);
        if (!$stmt) {
            $this->lastError = mysqli_error($link);
            return null;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $fila = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $fila;
    }

    public function actualizar($id, $data) {
        $id = intval($id);
        $sql = "UPDATE usuario SET nombre = ?, apellido = ?, correo = ?, direccion = ?, telefono = ?, numero_ficha = ?, cedula = ?, contrasena = ? WHERE id = ?";
        $link = $this->con->getLink();
        $stmt = mysqli_prepare($link, $sql);
        if (!$stmt) {
            $this->lastError = mysqli_error($link);
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            'ssssssssi',
            $data['nombre'],
            $data['apellido'],
            $data['correo'],
            $data['direccion'],
            $data['telefono'],
            $data['numero_ficha'],
            $data['cedula'],
            $data['contrasena'],
            $id
        );

        $ok = mysqli_stmt_execute($stmt);
        if (!$ok) {
            $this->lastError = mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function eliminar($id) {
        $id = intval($id);
        $sql = "DELETE FROM usuario WHERE id = ?";
        $link = $this->con->getLink();
        $stmt = mysqli_prepare($link, $sql);
        if (!$stmt) {
            $this->lastError = mysqli_error($link);
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        if (!$ok) {
            $this->lastError = mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
        return $ok;
    }

    public function getLastError() {
        return $this->lastError;
    }

    public function set($atributo, $valor) {
        $this->$atributo = $valor;
    }

    public function crear (){
        // verificar cedula única
        $sql2 = "SELECT * FROM usuario WHERE cedula = '$this->cedula'";
        echo $sql2; // Para depuración
        $resultado = $this->con->consultaRetorno($sql2);
        $filas = mysqli_num_rows($resultado);
        if ($filas == 0){
            // insertar con dirección adicional
            $sql="INSERT INTO usuario (cedula, nombre, apellido, correo, direccion, telefono, numero_ficha, contrasena) VALUES ('$this->cedula', '$this->nombre', '$this->apellido', '$this->correo', '$this->direccion', '$this->telefono', '$this->numero_ficha', '$this->contrasena')";
            $this->con->consultaSimple($sql);
            return true;
        } else {
            return false;
        }
    }

    public function editar() {
        $sql = "UPDATE usuario SET nombre='$this->nombre', apellido='$this->apellido', direccion='$this->direccion', telefono='$this->telefono', contrasena='$this->contrasena' WHERE id='$this->id'";
        $this->con->consultaSimple($sql);
    }
}
//fin de la clase miUsuario

?>