<?php

$palabra1="cantar";
$palabra2="simbolo";

$letraminuscula1=strtolower($palabra1);
$letraminuscula2=strtolower($palabra2);


$longitud1= strlen($letraminuscula1);
$longitud2= strlen($letraminuscula2);

if ($longitud1= $longitud2) {echo "Tienen la misma longitud";}
else {echo "No tienen la misma longitud";}

echo "<br>";


if ($longitud1= $longitud2) {echo "Son iguales";}
else {"No son iguales";}


?>