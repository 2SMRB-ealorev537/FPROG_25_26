<!DOCTYPE html>

    <head>

        <title> Ejercicio 10 arrays y bucles </title>

    </head>

    <body>

        <h3> Lista de colores: </h3>

        <?php

            $colores= ["Rojo", "Verde", "Azul", "Amarillo", "Naranja", "Morado"] ;

            echo "<ul>";

            foreach ($colores as $color) {

                echo "<li>$color</li>"; 

            }

                echo "</ul>" ;

        ?>


    </body>
    </html>