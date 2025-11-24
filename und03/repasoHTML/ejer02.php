<?php
$paises = ["España", "Portugal", "Italia", "Francia", "Egipto", "Brasil", "Eslovenia"];
$contador=0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ej2_Países</title>
</head>
<body>
    <h2>Países:</h2>
    <ul>
        <?php foreach($paises as $pais):?>
            <?php if (mb_strlen($pais) >=7 ):?>
                <li><?= $pais ?></li>
                <?php $contador++;?>
            <?php endif;?>
        <?php endforeach;?>
    </ul>
    <p>El número total de países con 7 letras es: <?=  $contador ?></p>
</body>
</html>
