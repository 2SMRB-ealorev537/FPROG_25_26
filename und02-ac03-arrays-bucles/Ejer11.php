<?php

    $videojuegos = ["The Legend of Zelda", "Minecraft", "Fortnite", "GTA VI", "Mario Kart", "Call of Duty"]; 


?>


<!DOCTYPE html>

<head>
    
    <title>Ejercicio 11 - Videojuegos</title>

</head>

<body>

    <h3>Lista de videojuegos:</h3>

   
    <ul>

        <?php foreach ($videojuegos as $juego): ?>

            <li><?= $juego ?></li>

            <?php endforeach; ?>
            

    </ul>

</body>
</html>