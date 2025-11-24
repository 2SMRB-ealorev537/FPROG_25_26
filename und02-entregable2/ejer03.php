<?php
// ejercicio3.php
$paises = ["España", "Australia", "Italia", "Francia", "Portugal", "Alemania"];


echo "<h2>Listado de países</h2>";
echo "<ul>";
foreach ($paises as $pais) {
    echo "<li>$pais</li>";
}
echo "</ul>";


echo "<p>Total de países: " . count($paises) . "</p>";
?>


Crea un programa en PHP, llamado ejercicio3.php. Crea un array con los siguientes países: "España", "Australia", "Italia", "Francia", "Portugal", “Alemania”.
Muestra todos los países en una lista HTML (<ul>).
Debajo, muestra: “Total de países: X”.


