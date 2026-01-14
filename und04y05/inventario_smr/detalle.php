<?php
include 'data.php' ;

//$productoencontrado = null (array vacio)
$productoEncontrado = [];

//compruebo si existe
if(isset($_GET["id"])) {
    $id=$_GET["id"]; //envio los datos

   //busco los datos
    foreach ($inventario as $producto){
        if($producto["id"] == $id){
            $productoEncontrado = $producto;
        }

    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href= "estilos.css">
</head>
<body>
    <div class= "container">
        <h1>Detalle del producto</h1>

        
        <?php if(!isset($_GET["id"])): ?>
             <!-- Aqui indicamos el mensaje cuando no se ha enviado el id -->
                <p class= "mensaje"> No se ha indicado ningun producto </p>
                <p><a class="boton" href="index.php">Volver</a></p>


        <?php elseif (count ($productoEncontrado) == 0): ?>
             <!-- Aqui indicamos el mensaje cuando no se encuentra el producto -->
             <p class= "mensaje"> No se ha encontrado el producto </p>
             <p><a class="boton" href="index.php">Volver</a></p>

        <?php else: ?>
            <!-- Aqui indicamos la información del producto cuando se encuentra -->
                <p>Nombre: <?= $productoEncontrado["nombre"] ?></p>
                <p>Categoría: <?= $productoEncontrado["categoria"] ?></p>
                <p>Stock: <?= $productoEncontrado["stock"] ?></p>
                <p>Estado: <?= $productoEncontrado["estado"] ?></p>

                <p>
                    <a class="boton" href="index.php">Volver</a>
                </p>
        <?php endif; ?>
    
    </div>    
</body>
</html>