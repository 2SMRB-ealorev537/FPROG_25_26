<?php


$mayor=false;


if(isset($_POST["solicitar"])){
    if(!empty($_POST["nombre"]) && !empty($_POST["edad"])){
        $user=$_POST["nombre"];
        $edad=$_POST["edad"];


        if($edad>=18){
            $mayor=true;
        }
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenid@ <?=$user?></h1>
    <h3>Tienes <?= $edad ?> años </h3>
    <h4>
        <?php if($mayor): ?>
            Eres mayor de edad.
        <?php else: ?>
            Eres menor de edad.
        <?php endif; ?>
    </h4>
</body>
</html>

