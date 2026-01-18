<?php
// ejercicio6.php
$productos = [
    "Camiseta" => 15,
    "Pantalón" => 25,
    "Zapatillas" => 45,
    "Gorra" => 12,
    "Sudadera" => 30
];


$total = array_sum($productos);


echo "<!DOCTYPE html>
<html>
<head>
<title>Lista de productos</title>
<style>
body { font-family: Arial, sans-serif; text-align: center; }
table { border-collapse: collapse; width: 60%; margin: 30px auto; }
th, td { border: 1px solid #666; padding: 10px; }
th { background-color: #eee; }
tfoot td { font-weight: bold; background-color: #f5f5f5; }
</style>
</head>
<body>";


echo "<h2>Lista de productos</h2>";
echo "<table>";
echo "<tr><th>Producto</th><th>Precio (€)</th><th>¿Caro?</th></tr>";


foreach ($productos as $nombre => $precio) {
    $caro = ($precio > 20) ? "Sí" : "No";
    echo "<tr><td>$nombre</td><td>$precio</td><td>$caro</td></tr>";
}


echo "<tfoot><tr><td colspan='3'>Total de los productos: $total €</td></tr></tfoot>";
echo "</table>";
echo "</body></html>";
?>


Crea un programa PHP, llamado ejercicio6.php.
Crea un array asociativo llamado $productos donde la clave sea el nombre del producto y el valor el precio. Pinta una tabla HTML con el siguiente estilo: nombre del producto, precio y una tercera columna “¿Caro?” que muestre “Sí” si el precio es mayor de 20 y “No” si no.
Al final, muestra el precio total de todos los productos.
