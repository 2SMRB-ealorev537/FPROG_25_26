<?php

if(isset($_POST["calcular"])){
$numero = $_POST["number"]; }

echo "<table border='1'>";
echo "<tr><th>$numero x N</th><th>Resultado</th></tr>";

for($i=1; $i<=10; $i++){
    echo "<tr><td>$numero x $i</td><td>".$numero*$i."</td></tr>";
}

echo "</table>";
?>
