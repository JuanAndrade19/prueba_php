<?php
    class conexion {
        private $host;
        private $user;
        private $pass;
        private $db;
        private $con;
        private $lastError;

        public function __construct() {
            $this->host = 'localhost';
            $this->user = 'root';
            $this->pass = '';
            $this->db = 'usuarios';

            $this->con = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
            if (mysqli_connect_errno()) {
                $this->lastError = "Error al conectar a $this->db: " . mysqli_connect_error();
            }
        }//Finalizacion del constructor

        public function consultaSimple($sql) {
            mysqli_query($this->con, $sql);
        }

        public function consultaRetorno($sql) {
            return mysqli_query($this->con, $sql);
        }

        public function getLink() {
            return $this->con;
        }

        public function getLastError() {
            return $this->lastError ?? null;
        }

    }//Finalizacion de la clase conexion

    //$miConexion = new conexion();
?>
