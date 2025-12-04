<?php
$check=false;
if(isset($_POST["enviado"])){


    if(!empty($_POST["nombre"] && !empty($_POST["rol"]))){
        $user=$_POST["nombre"];
        $rol=$_POST["rol"];
        $check=true;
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
        <?php if($rol == "Alumno"):?>
            <p>Bienvevido a Moodle Alumno:<?= $user ?></p>
        <?php else: ?>
            <p>Bienvenidos a Moodle Profesor:<?= $user?></p>
        <?php endif;?>
    <?php else:?>
        <p>Datos incorrectos</p>
    <?php endif;?>
    <a href="ej1_formulario.php">Volver al formulario</a>
</body>
</html>
<?php
$check=false;
if(isset($_POST["enviado"])){


    if(!empty($_POST["nombre"] && !empty($_POST["rol"]))){
        $user=$_POST["nombre"];
        $rol=$_POST["rol"];
        $check=true;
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
        <?php if($rol == "Alumno"):?>
            <p>Bienvevido a Moodle Alumno:<?= $user ?></p>
        <?php else: ?>
            <p>Bienvenidos a Moodle Profesor:<?= $user?></p>
        <?php endif;?>
    <?php else:?>
        <p>Datos incorrectos</p>
    <?php endif;?>
    <a href="ej1_formulario.php">Volver al formulario</a>
</body>
</html>