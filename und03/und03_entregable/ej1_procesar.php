<?php
$check=false;
$notamedia= "nota1"*0.25 +"nota2"*0.25+"nota3"*0.25+"nota4"*0.25;
if(isset($_POST["enviado"])){


    if(!empty($_POST["nombre"] && !empty($_POST["nota1"]))){
        $user=$_POST["nombre"];
        $notamedia=$_POST["nota"];
        $check=true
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
    <?php if($check):?>
        <?php if($nota1 == "Alumno"):?>
            <p>Suspenso<?= $user ?></p>
        <?php else: ?>
            <p>Aprobado<?= $user?></p>
        <?php endif;?>
        <?php else: ?>
            <p>Notable<?= $user?></p>
        <?php endif;?>
        <?php else: ?>
            <p>Sobresaliente<?= $user?></p>
        <?php endif;?>
    <?php else:?>
        <p>Datos incorrectos</p>
    <?php endif;?>
    <a href="ej1_formulario.php">Volver al formulario</a>
</body>
</html>
