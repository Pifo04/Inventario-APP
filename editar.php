<?php
require 'conexion.php';

$id = $_GET['id'];

// Traer los datos actuales del producto
$sql = "SELECT * FROM productos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$producto = $resultado->fetch_assoc();

// Si se envió el formulario, actualizar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];

    $sql = "UPDATE productos SET nombre=?, cantidad=?, precio=? WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sidi", $nombre, $cantidad, $precio, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Editar producto</h1>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" value="<?= $producto['cantidad'] ?>" required>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required>

        <button type="submit">Actualizar</button>
    </form>
    <a href="index.php">Volver</a>
</body>