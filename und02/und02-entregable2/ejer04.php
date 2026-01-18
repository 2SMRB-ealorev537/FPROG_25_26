<?php
// ejercicio4.php
$paises = ["España", "Australia", "Italia", "Francia", "Portugal", "Alemania"];


echo "<h2>Países con más de 7 letras</h2>";
echo "<ul>";
$filtrados = [];


foreach ($paises as $pais) {
    if (strlen($pais) > 7) {
        echo "<li>$pais</li>";
        $filtrados[] = $pais;
    }
}
echo "</ul>";


echo "<p>Total de países con más de 7 letras: " . count($filtrados) . "</p>";
?>


Basándote en el ejercicio 3. Crea de nuevo un programa en PHP, llamado ejercicio4.php.
Copia el array del ejercicio anterior y muestra en una lista HTML, solo aquellos nombres de países cuyo nombre sea mayor a 7 letras.
Debajo, muestra: “Total de países: X” usando la función determinada para calcular el tamaño de un array.
Haz uso de la estructura de HTML.
