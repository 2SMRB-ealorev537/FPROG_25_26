<?php
// ejercicio1.php
$numero = rand(20, 60);
echo "<h2>Números múltiplos de 3:</h2>";


$contador = 0;
$suma = 0;


for ($i = 1; $i <= $numero; $i++) {
    if ($i % 3 == 0) {
        echo "<p>Número: $i</p>";
        $contador++;
        $suma += $i;
    }
}


echo "<p>Total de múltiplos de 3 entre 1 y $numero: $contador</p>";
echo "<p>Suma acumulada: $suma</p>";
?>


Escribe un programa en PHP, llamado ejercicio1.php, que genere un número aleatorio entre 20 y 60.
Recorre los números desde 1 hasta ese número y muestra solo los múltiplos de 3 dentro de etiquetas <p>.
Al final, muestra cuántos múltiplos de 3 has encontrado y la suma acumulativa de estos.
