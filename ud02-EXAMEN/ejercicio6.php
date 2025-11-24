<?php
$enlaces = ["http://localhost/fprog_25_26/ud02-EXAMEN/ejercicio1.php", "http://localhost/fprog_25_26/ud02-EXAMEN/ejercicio2.php", "http://localhost/fprog_25_26/ud02-EXAMEN/ejercicio3.php", "http://localhost/fprog_25_26/ud02-EXAMEN/ejercicio4.php" , "http://localhost/fprog_25_26/ud02-EXAMEN/ejercicio5.php" , "http://localhost/fprog_25_26/ud02-EXAMEN/ejercicio6.php" ];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ej6_Enlaces</title>
</head>
<body>
    <h1>Mis enlaces: </h1>
    <?php foreach ($enlaces as $web): ?>
    <p> <a href = <?= $web ?> > <?= $web ?> </a> </p>
    <?php endforeach;?>


</body>
</html>
 