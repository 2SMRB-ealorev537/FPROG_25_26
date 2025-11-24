<?php
$enlaces = ["https://www.google.com", "https://www.wikipedia.org", "https://www.php.net", "https://www.youtube.com"];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ej1_Enlaces</title>
</head>
<body>
    <h1>Mis enlaces favoritos</h1>
    <?php foreach ($enlaces as $web): ?>
    <p> <a href = <?= $web ?> > <?= $web ?> </a> </p>
    <?php endforeach;?>


</body>
</html>
