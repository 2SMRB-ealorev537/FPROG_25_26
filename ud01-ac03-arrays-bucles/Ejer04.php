<?php

    $nombres= ["Esther", "Adrián", "Daniel", "Rita", "Miguel"];
    $premios= ["Viaje a Egipto", "Samsung Galaxy S25 Ultra", "Una cena gratis", "Perfume a elegir"];

    $num= rand(0, count($nombres)-1);
    $numobj= rand(0, count($premios)-1);

?>
<!DOCTYPE html>
<html>
<head>

    <title> Ejercicio 4 arrays y bucles </title>

<body>

<p> <?= "¡$nombres[$num] ha ganado un $premios[$numobj]!" ?> </p>





</body>
</head>
</html>