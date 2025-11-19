<?php

$temperatura= 19;

echo "Temperatura de hoy $temperatura ºC";

echo "<br>";

if ($temperatura<10) {echo "Hoy hace frío";}
elseif ($temperatura <=25 ) {echo "Hoy el día esta templado";}
elseif ($temperatura <=40) {echo "Hoy el día parece caluroso";}
else {echo "Hoy el día parece caluroso, ALERTA: Ola de calor";}

echo "<br>";





?>