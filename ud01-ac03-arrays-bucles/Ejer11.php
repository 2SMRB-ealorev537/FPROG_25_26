<!DOCTYPE html>

<head>
    
    <title>Ejercicio 11 - Videojuegos</title>

</head>

<body>

    <h3>Lista de videojuegos:</h3>

    <?php

         $videojuegos = ["The Legend of Zelda", "Minecraft", "Fortnite", "GTA VI", "Mario Kart", "Call of Duty"];

            echo "<ul>";

        foreach ($videojuegos as $juego) {

            echo "<li>$juego</li>";
            }

             echo "</ul>";
    ?>
</body>
</html>