<?php

$saludo= "Hola chicos! ¿Cómo estáis?";
$saludominuscula= strtolower($saludo);

if(strpos($saludominuscula, "hola") !== false)
{echo "El saludo contiene la palabra 'Hola'";}
else{"El saludo no contiene la palabra 'Hola'";}


?>