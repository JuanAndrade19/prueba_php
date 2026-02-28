<?php

class Enrutador{

    public function cargarVista($vista) {
        
        switch ($vista){
            case 'crear':
                include_once ("vista/crear.php");
                break;
            default:
                include_once ("vista/error404.php");
        }
    }//fin del método cargarVista

    public function validarVista($variable) {
        
    }//fin del método validarVista
}
?>