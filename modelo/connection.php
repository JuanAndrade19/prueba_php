<?php
    class conexion {
        private $host;
        private $user;
        private $pass;
        private $db;
        private $con;

        public function __construct() {
            $this->host = 'localhost';
            $this->user = 'root';
            $this->pass = '';
            $this->db = 'usuarios';

            $this->con=mysqli_connect($this->host, $this->user, $this->pass, $this->db);
            if(mysqli_errno($this->con)) {
                echo "Error al conectar a $this->db" . mysqli_error($this->con);
            }
                else {
                    echo "Conexión exitosa a la base de datos $this->db";
                }
        
        }//Finalizacion del constructor

        public function consultaSimple($sql) {
            mysqli_query($this->con, $sql);
        }

        public function consultaRetorno($sql) {
            return mysqli_query($this->con, $sql);
        }


    }//Finalizacion de la clase conexion

    //$miConexion = new conexion();
?>