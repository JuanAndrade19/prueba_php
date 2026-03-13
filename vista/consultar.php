<?php
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $controlador = new ControladorUsuario();
    $usuario = $controlador->obtener($id);
?>

<h1>Consultar Usuario</h1>

<?php if (!$usuario): ?>
    <div style="color: darkred; font-weight: bold;">Usuario no encontrado.</div>
    <p><a href="index.php">Volver a inicio</a></p>
<?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr><th>ID</th><td><?php echo htmlspecialchars($usuario['id']); ?></td></tr>
        <tr><th>Nombre</th><td><?php echo htmlspecialchars($usuario['nombre']); ?></td></tr>
        <tr><th>Apellido</th><td><?php echo htmlspecialchars($usuario['apellido']); ?></td></tr>
        <tr><th>Correo</th><td><?php echo htmlspecialchars($usuario['correo']); ?></td></tr>
        <tr><th>Dirección</th><td><?php echo htmlspecialchars($usuario['direccion']); ?></td></tr>
        <tr><th>Teléfono</th><td><?php echo htmlspecialchars($usuario['telefono']); ?></td></tr>
        <tr><th>Número Ficha</th><td><?php echo htmlspecialchars($usuario['numero_ficha']); ?></td></tr>
        <tr><th>Cédula</th><td><?php echo htmlspecialchars($usuario['cedula']); ?></td></tr>
        <tr><th>Contraseña</th><td><?php echo htmlspecialchars($usuario['contrasena']); ?></td></tr>
    </table>

    <p>
        <a href="index.php">Volver a inicio</a> |
        <a href="?cargar=editar&id=<?php echo urlencode($usuario['id']); ?>">Editar</a> |
        <a href="?cargar=eliminar&id=<?php echo urlencode($usuario['id']); ?>" onclick="return confirm('¿Eliminar este registro?');">Eliminar</a>
    </p>
<?php endif; 

?>