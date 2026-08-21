<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];

    $stmt = $conexion->prepare("INSERT INTO productos (nombre, cantidad, precio) VALUES (?, ?, ?)");
    $stmt->bind_param("sid", $nombre, $cantidad, $precio);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar producto</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Agregar producto</h1>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" required>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" required>

        <button type="submit">Guardar</button>
    </form>
    <a href="index.php">Volver</a>
</body>
</html>