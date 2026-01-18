<?php

// Indexados

$colores = ["Verde", "Azul","Amarillo"];

foreach ($colores as $color) {

        echo "<p>$color</p>";

}

echo "<hr>";

//Asociativo

$edades = [
            "María" => 20,
            "Carla" => 27,
            "Juan" => 15
];

foreach ($edades as $nombre => $edad) {

        if ($edad > 18){

        echo "<p>$nombre tiene $edad años</p>";

        }

    }

echo "<hr>";



