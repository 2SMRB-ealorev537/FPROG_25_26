<?php
// ejercicio2.php
$enlaces = [
    "https://www.google.com",
    "https://www.wikipedia.org",
    "https://www.php.net",
    "https://www.youtube.com"
];


echo "<h2>Mis enlaces favoritos</h2>";
foreach ($enlaces as $url) {
    echo "<p><a href='$url'>$url</a></p>";
}
?>


Crea un programa PHP, llamado ejercicio2.php.
Crea un array indexado llamado $enlaces que contenga varias URL completas de páginas web (por ejemplo: "https://www.google.com", "https://www.wikipedia.org",  "https://www.php.net", "https://www.youtube.com ").
Recorre el array y pinta un enlace por cada uno de los elementos del array. Para que haya un salto de línea, engloba la etiqueta a en una <p>, tal y como se muestra abajo.
La estructura de un enlace en HTML es la siguiente:
<p><a href="enlace.com">Enlace</a></p>
