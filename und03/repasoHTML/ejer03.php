<?php
// Array asociativo: coche => imagen
$coches = [
    "Seat Ibiza" => "https://www.seat.es/content/dam/public/seat-website/carworlds/new-cw-ibiza/overview/version-view/ibiza-reference/seat-ibiza-reference-colour-candy-white.png",
    "Renault Clio" => "https://fotos.quecochemecompro.com/renault-clio/41159543.jpeg?size=750x400",
    "Ford Fiesta" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7F-n-WBWlVNRtcioY6SGwBavsHdAuNQKOTA&s",
    "Opel Corsa" => "https://cloud.leparking.fr/2021/12/14/08/32/opel-corsa-opel-corsa-2022-noir_8370871138.jpg"
];


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EJ3_Coches</title>
</head>
<body>
    <h1>Listado de coches disponibles:</h1>


    <?php foreach($coches as $nombre=>$imagen):?>
        <p><?= $nombre; ?></p>
        <img src=<?= $imagen ?> width="50" height="50"/>
    <?php endforeach;?>
</body>
</html>
