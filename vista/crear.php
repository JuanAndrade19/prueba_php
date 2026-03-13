<h1>Agregar nuevo usuario</h1>

<form action="" method="post">
    <label for="">Cédula</label><br>
    <input type="text" name="cedula" required><br><br>

    <label for="">Nombre</label><br>
    <input type="text" name="nombre" required><br><br>

    <label for="">Apellido</label><br>
    <input type="text" name="apellido" required><br><br>

    <label for="">Correo</label><br>
    <input type="text" name="correo" required><br><br>

    <label for="">Dirección</label><br>
    <input type="text" name="direccion"><br><br>

    <label for="">Teléfono</label><br>
    <input type="text" name="telefono" required><br><br>

    <label for="">Número de Ficha</label><br>
    <input type="text" name="numero_ficha" required><br><br>

    <label for="">Contraseña</label><br>
    <input type="text" name="contrasena" required><br><br>

    <input type="submit" name="EnviarRegistro" value="Registrar">
</form>

<?php
    $controlador = new ControladorUsuario();
    if (isset($_POST['EnviarRegistro'])){
        //metodo para crear el usuario
        $resultado = $controlador->crear(
            $_POST['cedula'],
            $_POST['nombre'],
            $_POST['apellido'],
            $_POST['correo'],
            $_POST['direccion'],
            $_POST['telefono'],
            $_POST['numero_ficha'],
            $_POST['contrasena']
        );
        if ($resultado) {
            echo "Usuario creado exitosamente.";
        } else {
            echo "Error al crear el usuario: " . $controlador->getLastError();
        }
    }