<?php
include 'data.php';

$productoEncontrado = [];

if(isset($_GET["id"])){

    $id = $_GET["id"];

    foreach($inventario as $producto){
        if($producto["id"] == $id){
            $productoEncontrado = $producto;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del producto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

    <h1>Detalle del producto</h1>

    <?php if(!isset($_GET["id"])): ?>

        <p class="mensaje">No se ha indicado ningún producto</p>
        <a class="boton" href="index.php">Volver</a>

    <?php elseif(count($productoEncontrado) == 0): ?>

        <p class="mensaje">No se ha encontrado el producto</p>
        <a class="boton" href="index.php">Volver</a>

    <?php else: ?>

        <p><strong>Nombre:</strong> <?= $productoEncontrado["nombre"] ?></p>
        <p><strong>Categoría:</strong> <?= $productoEncontrado["categoria"] ?></p>
        <p><strong>Marca:</strong> <?= $productoEncontrado["marca"] ?></p>
        <p><strong>Modelo:</strong> <?= $productoEncontrado["modelo"] ?></p>
        <p><strong>Stock:</strong> <?= $productoEncontrado["stock"] ?></p>
        <p><strong>Estado:</strong> <?= $productoEncontrado["estado"] ?></p>

        <br>

        <?php if($productoEncontrado["stock"] > 0): ?>

            <a class="boton" href="solicitar.php?id=<?= $productoEncontrado["id"] ?>">Solicitar préstamo</a>

        <?php else: ?>

            <p style="color:red; font-weight:bold;">No hay unidades disponibles para préstamo</p>

        <?php endif; ?>

        <br><br>
        <a class="boton" href="index.php">Volver</a>

        <?php endif; ?>


</div>

</body>
</html>