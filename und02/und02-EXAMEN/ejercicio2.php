<?php

$numeroAleatorio1 = rand(1, 30);
$numeroAleatorio2 = rand(1, 30);
$numeroAleatorio3 = rand(1, 30);
$numeroAleatorio4 = rand(1, 30);
$numeroAleatorio5 = rand(1, 30);
$numeroAleatorio6 = rand(1, 30);
$numeroAleatorio7 = rand(1, 30);
$numeroAleatorio8 = rand(1, 30);
$numeroAleatorio9 = rand(1, 30);
$numeroAleatorio10 = rand(1, 30);

echo "<h3>Número 1: $numeroAleatorio1</h3>";
echo "<h3>Número 2: $numeroAleatorio2</h3>";
echo "<h3>Número 3: $numeroAleatorio3</h3>";
echo "<h3>Número 4: $numeroAleatorio4</h3>";
echo "<h3>Número 5: $numeroAleatorio5</h3>";
echo "<h3>Número 6: $numeroAleatorio6</h3>";
echo "<h3>Número 7: $numeroAleatorio7</h3>";
echo "<h3>Número 8: $numeroAleatorio8</h3>";
echo "<h3>Número 9: $numeroAleatorio9</h3>";
echo "<h3>Número 10: $numeroAleatorio10</h3>";

$media= ($numeroAleatorio1 + $numeroAleatorio2 + $numeroAleatorio3 + $numeroAleatorio4 +$numeroAleatorio5 +$numeroAleatorio6 +
$numeroAleatorio7 +$numeroAleatorio8 +$numeroAleatorio9 + $numeroAleatorio10);

$total= $media / 2;

echo "La media total es $total";
        
    
?>
