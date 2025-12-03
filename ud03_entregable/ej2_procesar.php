<?php


$nombre=false;
$metodo=false;
$email=false;
$numero=false;
$horario=false;


if(isset($_POST["enviado"])){
    if(!empty($_POST["nombre"]) && !empty($_POST["metodo"])&& !empty($_POST["horario"])&&
    !empty($_POST["email"])&& !empty($_POST["numero"])){
        $nombre=$_POST["nombre"];
        $metodo=$_POST["metodo"];
        $email=$_POST["email"];
        $numero=$_POST["numero"];
        $horario=$_POST["horario"];

        if($nombre=""){
            $nombre=true;
        endif;
        if($email=""){
            $email=true;}
        endif;
        if($numero=""){
                $numero=true;
        }
        endif;
        if($email="@"){
            $email=true;
    }
        endif;
    



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Gracias, <?php= $nombre ?></h1>
    <h3>Nos pondremos en contacto contigo por <?= $metodo ?> en horario <?= $horario ?></h3>
    
    <h4>
        <?php if($nombre): ?>
            El nombre es correcto.
        <?php else: ?>
            El nombre no es correcto.
        <?php endif; ?>
        <?php if($email): ?>
            El email es correcto.
        <?php else: ?>
            El email no es correcto.
        <?php endif; ?>
        <?php if($numero): ?>
            El numero es correcto.
        <?php else: ?>
            El numero no es correcto.
        <?php endif; ?>
    
    <?php else:?>
        <p>Debe indicar la información</p>
    <?php endif;?>
    <a href="ej1_formulario.php">Volver al formulario</a>
    </h4>
</body>
</html>
