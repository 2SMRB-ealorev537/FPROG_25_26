<?php
// ejercicio5.php
$coches = [
    "Seat Ibiza" => "https://www.seat.es/content/dam/public/seat-website/carworlds/new-cw-ibiza/overview/version-view/ibiza-reference/seat-ibiza-reference-colour-candy-white.png",
    "Renault Clio" => "https://fotos.quecochemecompro.com/renault-clio/41159543.jpeg?size=750x400",
    "Ford Fiesta" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7F-n-WBWIVNRtcioY6SGwBavsHdAuNOKOTA&s",
    "Opel Corsa" => "https://cloud.leparking.fr/2021/12/14/08/32/opel-corsa-opel-corsa-2022-noir_8370871138.jpg"
];


echo "<h2>Coches en venta</h2>";
foreach ($coches as $nombre => $imagen) {
    echo "<p>$nombre<br><img src='$imagen' alt='$nombre' width='300'></p>";
}
?>


Crea un programa PHP, llamado ejercicio5.php.
Crea un array asociativo llamado $coches donde la clave sea el nombre del coche y el valor la ruta de su imagen.
Recorre el array y muestra, para cada coche, un párrafo <p> con su nombre y la imagen correspondiente.
Los datos son los siguientes:
 "Seat Ibiza"
“https://www.seat.es/content/dam/public/seat-website/carworlds/new-cw-ibiza/overview/version-view/ibiza-reference/seat-ibiza-reference-colour-candy-white.png ”
  "Renault Clio":
“https://fotos.quecochemecompro.com/renault-clio/41159543.jpeg?size=750x400 ”
  "Ford Fiesta"
“https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7F-n-WBWlVNRtcioY6SGwBavsHdAuNQKOTA&s”
 "Opel Corsa"
“https://cloud.leparking.fr/2021/12/14/08/32/opel-corsa-opel-corsa-2022-noir_8370871138.jpg”
