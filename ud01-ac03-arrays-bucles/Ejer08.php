<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Tabla de multiplicar</title>

</head>

<body>

<?php

         $numero = 4; 

            echo"<h2>Tabla de multiplicar del $numero</h2>";

        for ($i = 0; $i <= 10; $i++) {
       
             echo "<p>$numero x $i = " . ($numero * $i) . "</p>";
    }
    
?>

</body>
</html>