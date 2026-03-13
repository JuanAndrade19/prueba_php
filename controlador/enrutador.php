<?php

class Enrutador{

    public function cargarVista($vista) {
        switch ($vista){
            case 'inicio':
                include_once ("vista/inicio.php");
                break;
            case 'crear':
                include_once ("vista/crear.php");
                break;
            case 'consultar':
                include_once ("vista/consultar.php");
                break;
            case 'editar':
                include_once ("vista/editar.php");
                break;
            case 'eliminar':
                include_once ("vista/eliminar.php");
                break;
            default:
                include_once ("vista/error404.php");
        }
    }//fin del método cargarVista

    public function validarVista($variable) {
        // Treat empty values as invalid so the caller can decide the default behavior.
        return !empty($variable);
    }//fin del método validarVista
}
?>