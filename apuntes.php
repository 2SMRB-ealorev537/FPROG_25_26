Programación ud2 entregables
Entregable 1
1.
<?php
// ejercicio1.php

// Importe total vendido
$ventas = 1500.00;

// Porcentaje de comisión (por ejemplo, 0.15 = 15%)
$comisionPorcentaje = 0.18;

// Comprobamos si supera el 20%
if ($comisionPorcentaje > 0.20) {
    echo "Comisión no permitida: supera el límite máximo.";
} else {
    // Calculamos la comisión
    $comision = $ventas * $comisionPorcentaje;

    // Total a cobrar
    $total = $ventas + $comision;

    // Mostramos resultados con 2 decimales
    echo "Comisión obtenida: " . number_format($comision, 2) . " €<br>";
    echo "Total a cobrar: " . number_format($total, 2) . " €";
}
?>

2.
<?php
// ejercicio2.php

// Temperatura en grados Celsius
$temperatura = 42;

if ($temperatura < 10) {
    echo "Hoy hace frío";
} elseif ($temperatura >= 10 && $temperatura <= 25) {
    echo "Hoy el día está templado";
} else {
    echo "Hoy el día parece caluroso";

    // Aviso adicional si supera 40
    if ($temperatura > 40) {
        echo " - ALERTA: Ola de calor";
    }
}
?>






3.
<?php
// ejercicio3.php

// Calificaciones de los resultados de aprendizaje
$ra1 = 7;
$ra2 = 6.5;
$ra3 = 8;
$ra4 = 10;

// Cálculo de la nota final
$notaFinal = (0.2 * $ra1) + (0.2 * $ra2) + (0.3 * $ra3) + (0.3 * $ra4);

// Mostramos el mensaje correspondiente
if ($notaFinal == 10) {
    echo "Increíble, has obtenido matrícula de honor, tienes un 10.";
} elseif ($notaFinal >= 5) {
    echo "Enhorabuena has aprobado el módulo Fundamentos de Programación con un " . number_format($notaFinal, 2);
} else {
    echo "Lo siento, no has superado fundamentos de programación, tienes un " . number_format($notaFinal, 2);
}
?>

4.
<?php
// ejercicio4.php

$palabra1 = "Hola";
$palabra2 = "hOlaMundo";

// Comprobación de longitud
if (strlen($palabra1) == strlen($palabra2)) {
    echo "Ambas palabras tienen la misma longitud.<br>";
} else {
    echo "Las palabras NO tienen la misma longitud.<br>";
}

// Comprobación de igualdad ignorando mayúsculas/minúsculas
if (strcasecmp($palabra1, $palabra2) == 0) {
    echo "Las palabras son iguales ignorando mayúsculas/minúsculas.";
} else {
    echo "Las palabras NO son iguales ignorando mayúsculas/minúsculas.";
}
?>








5.
<?php
// ejercicio5.php

$edadActual = 52;
$edadJubilacion = 65;

// Cálculo de los años que faltan
$aniosRestantes = $edadJubilacion - $edadActual;

if ($edadActual >= $edadJubilacion) {
    echo "Ya puede jubilarse.";
} else {
    echo "Le quedan " . $aniosRestantes . " años para jubilarse.";
}
?>

6.
<?php
$numero=rand(1,6);


echo"Ha salido:$numero<br>";
if($numero == 1){
echo"<img src='./Imagenes/cara_dado1.png'/>";
}
elseif($numero == 2){
    echo"<img src='./Imagenes/cara_dado2.png'/>";
}
elseif($numero == 3){
    echo"<img src='./Imagenes/cara_dado3.png'/>";
}
elseif($numero == 4){
    echo"<img src='./Imagenes/cara_dado4.png'/>";
}
elseif($numero == 5){
    echo"<img src='./Imagenes/cara_dado5.png'/>";
}
elseif($numero == 6){
    echo"<img src='./Imagenes/cara_dado6.png'/>";
}
?>
Forma de la profe
<?php
$cara = rand(1, 6);
$ruta = "assets/cara_dado" . $cara . ".png"; 

echo "<h1>Ha salido: $cara</h1>";
echo '<img src="' . $ruta . '" alt="Dado ' . $cara . '" width="140" height="140">';
?>




7.
<?php
// Generar dos números aleatorios entre 1 y 6
$dado1 = rand(1,6);
$dado2 = rand(1,6);

// Mostrar los resultados
echo "Dado 1: $dado1 <br>";
echo "Dado 2: $dado2 <br>";

// Mostrar las imágenes correspondientes
echo "<img src='./Imagenes/cara_dado$dado1.png' alt='Dado 1' />";
echo "<img src='./Imagenes/cara_dado$dado2.png' alt='Dado 2' />";

// Comprobar si es pareja o cuál es mayor
if ($dado1 == $dado2) {
    echo "<p>¡Ha salido una pareja de $dado1!</p>";
} else {
    $mayor = ($dado1 > $dado2) ? $dado1 : $dado2;
    echo "<p>El dado mayor es: $mayor</p>";
}
?>
Forma de la profe
<?php
$d1 = rand(1, 6);
$d2 = rand(1, 6);
$ruta1 = "assets/cara_dado" . $d1 . ".png";
$ruta2 = "assets/cara_dado" . $d2 . ".png";

echo "<h1>Tirada: $d1 y $d2</h1>";
echo '<img src="' . $ruta1 . '" alt="Dado ' . $d1 . '" width="120" height="120">';
echo '<img src="' . $ruta2 . '" alt="Dado ' . $d2 . '" width="120" height="120">';

echo "<br>";

if ($d1 == $d2) {
    echo "<h2>¡Pareja de valores iguales!</h2>";
} else {
    if ($dado1 > $dado2) {
        echo "El mayor valor es: $dado1";
    } elseif ($dado2 > $dado1) {
        echo "El mayor valor es: $dado2";
    }
}
?>










Entregable 2
1.
<?php
// Generar un número aleatorio entre 20 y 60
$numeroAleatorio = rand(20, 60);

echo "<h3>Número generado: $numeroAleatorio</h3>";

// Variables para contar y acumular la suma de múltiplos de 3
$contador = 0;
$suma = 0;

// Recorrer del 1 hasta el número aleatorio
for ($i = 1; $i <= $numeroAleatorio; $i++) {
    if ($i % 3 == 0) { // Comprobar si es múltiplo de 3
        echo "<p>$i</p>";
        $contador++;
        $suma += $i;
    }
}

// Mostrar resultados finales
echo "<p>Se encontraron $contador múltiplos de 3.</p>";
echo "<p>La suma acumulada de los múltiplos de 3 es: $suma</p>";
?>

2.
<?php


$enlaces=[
"https://www.google.com",
"https://www.wikipedia.org",
"https://www.php.net",
"https://www.youtube.com"
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio2</title>
</head>
<body>
    <h1>Mis enlaces favoritos</h1>
    <?php foreach($enlaces as $web): ?>
    <p>
        <a href=<?= $web ?>> <?= $web ?></a>
    </p>
    <?php endforeach; ?>
</body>
</html>
3. y 4. ya que el 3 era para que le enseñe la lista y el 4. te dice que le muestres a los países de 7 letras.
<?php


$paises = [
"España",
"Portugal",
"Italia",
"Francia",
"Egipto",
"Brasil",
"Eslovenia"
];
$contador=0;


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ej2_Países</title>
</head>
<body>
    <h2>Países:</h2>
    <ul>
        <?php foreach($paises as $pais): ?>
            <?php if(mb_strlen($pais)>=7): ?>
                <li> <?= $pais ?> </li>
                <?php $contador++; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
<p> El número total de países con 7 letras es: <?= $contador ?> </p>
</body>
</html>

















5.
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
    <title>Ejercicio5</title>
</head>
<body>
    <h1>Listado de coches disponibles:</h1>
    <?php foreach($coches as $nombre=>$imagen): ?>
        <p><?=$nombre;?></p>
        <img src=<?= $imagen?>  width="150" height="150"/>
    <?php endforeach;?>
</body>
</html>




















6.
<?php

$productos = [
    "Camiseta" => 15,
    "Pantalón" => 25,
    "Zapatillas" => 45,
    "Gorra" => 12,
    "Sudadera" => 30
];
$total=0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio6</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 30px auto;
        }
        th, td {
            border: 1px solid #666;
            padding: 10px;
        }
        th {
            background-color: #eee;
        }
        tfoot td {
            font-weight: bold;
            background-color: #f5f5f5;
        }    
</style>
</head>
<body>
    <h2>Lista de productos</h2>
    <table>
        <thead>
            <tr>
                <th> Producto </th>
                <th> Precio € </th>
                <th> ¿Caro? </th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($productos as $produ=>$precio):?>
                <tr>
                    <td><?= $produ?></td>
                    <td><?= $precio?></td>
                    <td>
                        <?php if($precio > 20): ?>
                            Sí
                        <?php else:?>
                            No
                        <?php endif;?>
                    </td>
                </tr>
                <?php $total += $precio?>
                <!--<?php $total = $total + $precio?> -->
            <?php endforeach?>
        </tbody>
    </table>
        <p>El total de los productos es:<?= $total ?> €</p>
</body>
</html>

