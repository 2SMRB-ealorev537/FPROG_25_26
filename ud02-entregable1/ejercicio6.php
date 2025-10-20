<?php

$dado = rand(1, 6);

echo "Dado 1: $dado";
echo "<br>";




switch ($dado) 

{
    case "1":
        $dado = "1";
        $imagen1 = "img src= 'C:\Users\2SMRB-ealorev537\Downloads\assets\assets\cara_dado1.png' ";
        break;
    case "2":
        $dado = "2";
        $imagen2 = "img src= 'C:\Users\2SMRB-ealorev537\Downloads\assets\assets\cara_dado2.png' ";
        break;
    case "3":
        $plato = "3";
        $imagen3 = "img src= 'C:\Users\2SMRB-ealorev537\Downloads\assets\assets\cara_dado3.png' ";
        break;
    case "4":
        $plato = "4";
        $imagen4 = "img src= 'C:\Users\2SMRB-ealorev537\Downloads\assets\assets\cara_dado4.png' ";
        break;
    case "5":
        $plato = "5";
        $imagen5 = "img src= 'C:\Users\2SMRB-ealorev537\Downloads\assets\assets\cara_dado5.png' ";
        break;
    default:
        $plato = "6";
        $imagen6 = "img src= 'C:\Users\2SMRB-ealorev537\Downloads\assets\assets\cara_dado6.png' ";
         break;

}





?>