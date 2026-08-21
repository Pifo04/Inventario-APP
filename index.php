<?php
require 'conexion.php';

$sql = "SELECT * FROM productos ORDER BY id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Inventario de Productos</h1>
    <a href="crear.php">+ Agregar producto</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= $fila['nombre'] ?></td>
            <td><?= $fila['cantidad'] ?></td>
            <td><?= $fila['precio'] ?></td>
            <td><?= $fila['fecha_registro'] ?></td>
            <td>
                <a href="editar.php?id=<?= $fila['id'] ?>">Editar</a>
                <a href="eliminar.php?id=<?= $fila['id'] ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>