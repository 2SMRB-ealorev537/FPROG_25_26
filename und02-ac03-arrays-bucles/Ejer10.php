<?php


    $colores= ["Rojo", "Verde", "Azul", "Amarillo", "Naranja", "Morado"] ;

?>

<!DOCTYPE html>

    <head>

        <title> Ejercicio 10 arrays y bucles </title>

    </head>

    <body>

        <h3> Lista de colores: </h3>

        <ul>

            <?php= foreach ($colores as $color): { ?>
                <li><?$color?></li>

            <?php= endforeach; ?>

        </ul>


    </body>
    </html>