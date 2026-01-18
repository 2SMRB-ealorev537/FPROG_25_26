

<?php

$animales = ["Perro", "Gato", "Burro", "Caballo", "Ratón"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animales</title>
</head>
<body>
   
    <h2> Animales </h2>
    <ul>

        <?php foreach ($animales as $animal): ?>

                <li><?= $animal?></li>

        <?php endforeach; ?>
        
    </ul>
</body>
</html>