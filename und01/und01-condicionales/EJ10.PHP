<?php
$dia = "jueves";

switch (strtolower($dia)) {
    case "lunes":
        $plato = "Lentejas";
        $imagen = "assets/lentejas.jpg";
    break;
    case "martes":
        $plato = "Macarrones";
        $imagen = "assets/macarrones.jpg";
    break;
    case "miércoles":
        $plato = "Arroz con pollo";
        $imagen = "assets/arroz_con_pollo.jpg";
    break;
    case "jueves":
        $plato = "Pizza";
        $imagen = "assets/pizza.jpg";
    break;
    case "viernes":
        $plato = "Hamburguesa";
        $imagen = "assets/hamburguesa.jpg";
    break;
    default:
        $plato = "No hay menú";
        $imagen = null;
    break;}

if ($imagen) 

echo "Plato del día para $dia: $plato<br>";