<?php
include 'detalle.php';

$agrupacionencontrada = null;


if(isset($_GET["id"])){

    $id = $_GET["id"];

    foreach($agrupaciones as $agrupacion){
        if($agrupacion["id"] == $id){
            $agrupacionencontrada = $agrupacion;
            break;
        }
    }
}



if(isset($_POST["solicitar"])){

    $id = $_POST["id_agrupacion"];
    $nombre = $_POST["nombre_usuario"];
    $puntos = $_POST["puntos"];
    $comentario = $_POST["comentario"];

    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Confirmación</title>
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
    <div class="contenedor">

        <h2 class="titulo">Estado de la Votación</h2>
        <div class="mensaje mensaje-ok">
                ¡Gracias por tu voto! Se ha registrado correctamente.
            </div>
        <div class="tarjeta">
        <h2 class="subtitulo">Resumen de tu voto</h2>

        <p class="texto"><strong>Agrupación:</strong> <?= $agrupacionencontrada["nombre"] ?></p>
        <p class="texto"><strong>Votante:</strong> <?= $nombre ?></p>
        <p class="texto"><strong>Puntuación:</strong> <?= $puntos ?></p>
        <p class="texto"><strong>Comentario:</strong> <?= $comentario ?></p>

        <br>
        <a class="boton" href="index.php">Volver al inventario</a>

    </div>
    </body>
    </html>
    <?php
    exit();
}
?>