<?php
/*
Muestra el detalle de una agrupación y el formulario para votar.
*/
include 'data.php';

$agrupacionencontrada = [];

if(isset($_GET["id"])){

    $id = $_GET["id"];

    foreach($agrupaciones as $agrupacion){
        if($agrupacion["id"] == $id){
            $agrupacionencontrada = $agrupacion;
            break;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de la Agrupación</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenedor">
    <?php if(!isset($_GET["id"])): ?>

        <p class="mensaje">No se ha indicado ninguna agrupacion</p>
        <a class="boton" href="index.php">Volver</a>

    <?php elseif(count($agrupacionencontrada) == 0): ?>

        <p class="mensaje">No se ha encontrado la agrupacion</p>
        <a class="boton" href="index.php">Volver</a>

    <?php else: ?>

        <h1 class="titulo"><?= $agrupacionencontrada["nombre"] ?></h1>

        <div class="tarjeta">
            <img src="img/<?= $agrupacionencontrada["imagen"] ?>" alt="<?= $agrupacionencontrada["nombre"] ?>"
                class="imagen">

            <p class="texto"><strong>Modalidad:</strong> <?= $agrupacionencontrada["tipo"] ?>
            </p>
            <p class="texto"><strong>Localidad:</strong> <?= $agrupacionencontrada["localidad"] ?>
            </p>
            <p class="texto"><strong>Categoría:</strong> <?= $agrupacionencontrada["categoria"] ?>
            </p>
            <p class="texto"><strong>Autor Letra:</strong> <?= $agrupacionencontrada["autor_letra"] ?>
            </p>
            <p class="texto"><strong>Autor Música:</strong> <?= $agrupacionencontrada["autor_musica"] ?>
            </p>
            <p class="texto"><strong>Director:</strong> <?= $agrupacionencontrada["director"] ?>
            </p>
            <p class="texto"><strong>Puesto COAC Anterior:</strong> <?= $agrupacionencontrada["puesto_anterior"] ?>
            </p>

            <p class="texto"><strong>Reseña / Descripción:</strong> <?= $agrupacionencontrada["descripcion"] ?>
            </p> 
        </div>


        <a href="index.php" class="boton">Volver al listado</a>

        <br>

        <!-- Formulario de votación -->
        <h2 class="subtitulo">Votar por esta agrupación</h2>
        <div class="formulario">
            <form action="solicitar.php" method="POST">
                <div class="grupo-formulario">
                    <label class="etiqueta">ID Agrupación:</label>
                    <input name="id_agrupacion" value="<?= $agrupacionencontrada['id'] ?>" class="campo" readonly>
                </div>

                <div class="grupo-formulario">
                    <label for="nombre" class="etiqueta">Tu Nombre:</label>
                    <input name="nombre_usuario" id="nombre" class="campo" required placeholder="Introduce tu nombre">
                </div>

                <div class="grupo-formulario">
                    <label for="puntos" class="etiqueta">Puntuación (1-10):</label>
                    <input type="number" name="puntos" id="puntos" class="campo" min="1" max="10" value="5" required>
                </div>

                <div class="grupo-formulario">
                    <label for="comentario" class="etiqueta">Comentario:</label>
                    <textarea name="comentario" id="comentario" class="campo" rows="4" required></textarea>
                </div>

                <button type="submit" class="boton" name="btn_votar">Enviar Voto</button>
            </form>
        </div>
        <?php endif; ?>

    </div>

</body>

</html>