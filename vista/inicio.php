<?php
    $controlador = new ControladorUsuario();
    $resultado = $controlador->listar();
    $sqlError = null;

    if ($resultado === false) {
        $sqlError = $controlador->getLastError();
    }
?>

<h1>Modulo de inicio</h1>

<h2>Lista de Usuarios</h2>

<?php if ($sqlError): ?>
    <div style="color: darkred; font-weight: bold; margin-bottom: 1rem;">
        Error en la consulta: <?php echo htmlspecialchars($sqlError); ?>
    </div>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Número Ficha</th>
            <th>Cédula</th>
            <th>Contraseña</th>
            <th>Acciones</th>
        </tr>
    </thead>
<?php
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while($fila = mysqli_fetch_array($resultado)){
            echo "<tr>";
            echo "<td>".$fila['id']."</td>";
            echo "<td>".$fila['nombre']."</td>";
            echo "<td>".$fila['apellido']."</td>";
            echo "<td>".$fila['correo']."</td>";
            echo "<td>".$fila['direccion']."</td>";
            echo "<td>".$fila['telefono']."</td>";
            echo "<td>".$fila['numero_ficha']."</td>";
            echo "<td>".$fila['cedula']."</td>";
            echo "<td>".$fila['contrasena']."</td>";

            // Links de acciones
            echo "<td>";
            echo "<a href=\"?cargar=consultar&id=".$fila['id']."\">Consultar</a> | ";
            echo "<a href=\"?cargar=editar&id=".$fila['id']."\">Editar</a> | ";
            echo "<a href=\"?cargar=eliminar&id=".$fila['id']."\" onclick=\"return confirm('¿Eliminar este registro?');\">Eliminar</a>";
            echo "</td>";

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan=10>No se encontraron registros o hubo un error en la consulta.</td></tr>";
    }
?>
</table>