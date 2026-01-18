<?php

$nota= rand(1,10);
echo "La nota obtenida es: $nota";
echo "<br>";

if ($nota >=9){echo "Excelente";}
elseif ($nota >=7){echo "Bien";}
elseif($nota>= 5){echo "Suficiente";}
else {echo"Insuficiente";}



?>