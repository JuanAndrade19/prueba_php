<?php
    include_once ("controlador/controlador.php");
    include_once ("controlador/enrutador.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP</title>
</head>
<body>
    <h1>CRUD CON PHP Y POO EN MVC</h1>
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="?cargar=crear">Registrar</a></li>
        </ul>
    </nav>
    <?php
        $enrutador = new Enrutador();

        // Load the requested view (if any) or show the default "inicio" view.
        $vista = isset($_GET['cargar']) ? $_GET['cargar'] : '';

        if ($enrutador->validarVista($vista)) {
            $enrutador->cargarVista($vista);
        } else {
            $enrutador->cargarVista('inicio');
        }

    ?>
</body>
</html>