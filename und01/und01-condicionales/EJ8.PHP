<?php

$dado1 = rand(1, 6);
$dado2 = rand(1, 6);

echo "Dado 1: $dado1";
echo "<br>";

echo "Dado 2: $dado2";

echo "<br>";

if ($dado1 == 6 && $dado2 == 6) 
{echo "¡Has sacado doble seis, la tirada perfecta!";}
elseif ($dado1 == $dado2)
{echo "Dados iguales pero no es una partida perfecta.";} 
else {echo "No ha sido una tirada perfecta.";}



?>