<?php
include "data.php";


//$viajeencontrado = null (array vacio)
$viajeencontrado= [];

//compruebo si existe
if(isset($_GET["id"])) {
    $id=$_GET["id"]; //envio los datos

   //busco los datos
    foreach ($viajes as $viaje){
        if($viaje["id"] == $id){
            $viajeencontrado = $viaje;
        }

    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del viaje</title>
    <link rel= "stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor">
        <h1>Detalle del viaje</h1>

           <?php if(!isset($_GET["id"])): ?>
             <!-- Aqui indicamos el mensaje cuando no se ha enviado el id -->
                 <div class="mensaje-error"> No se ha indicado ningun viaje </div>
                 <p><a class="boton" href="index.php">Volver</a></p>

             <?php else: ?>
            <!-- Aqui indicamos la información del viaje cuando se encuentra -->
               <div class="tarjeta">
                    <img class="imagen" src="lisboa"<?= $viajeencontrado["imagen"] ?>">
                    <p class="texto"><strong>Destino:</strong> <?= $viajeencontrado["destino"] ?> (<?= $viajeencontrado["pais"] ?>)</p>
                    <p class="texto"><strong>Tipo:</strong> <?= $viajeencontrado["tipo"] ?></p>
                    <p class="texto"><strong>Duración:</strong> <?= $viajeencontrado["duracion"] ?> días</p>
                    <p class="texto"><strong>Precio:</strong> <?= $viajeencontrado["precio"] ?> €</p>
                    <p class="texto"><strong>Plazas:</strong> <?= $viajeencontrado["plazas"] ?></p>
                    <p class="texto"><?= $viajeencontrado["descripcion"] ?></p>
                </div>
            <!-- Aqui indicamos la información para solicitar viaje -->

                <h2 class="subtitulo">Solicitar viaje</h2>

                    <form method="POST" action="solicitar.php" class="formulario">
                        <input type="hidden" name="id" value="<?= $viajeencontrado["id"] ?>">

                        <div class="grupo-formulario">
                            <label class="etiqueta">Nombre</label>
                            <input class="campo" type="text" name="nombre" required>
                        </div>

                        <div class="grupo-formulario">
                            <label class="etiqueta">Email</label>
                            <input class="campo" type="email" name="email" required>
                        </div>

                        <button class="boton">Enviar solicitud</button>
                    </form>

                    <a class="boton" href="index.php">Volver al listado</a>

            
        <?php endif; ?>
    </div>

</body>
</html>
    
</body>
</html>