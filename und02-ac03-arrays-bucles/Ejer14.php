<!DOCTYPE html>

<head>
 
    <title>Ejercicio 14 - Países y capitales</title>

    <style>

        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }

    </style>

</head>

<body>

    <h3>Países y sus capitales:</h3>

    <?php

    $paises = [

            "España" => "Madrid",
            "Francia" => "París",
            "Italia" => "Roma",
            "Alemania" => "Berlín",
            "Portugal" => "Lisboa",
            "Grecia" => "Atenas"
        ];

        echo "<table>";<?php

        $paises 

        echo "<tr> <th> País </th>
        <th> Capital </th> </tr>";

        foreach ($paises as $pais => $capital) {

            echo "<tr><td>$pais</td><td>$capital</td></tr>";
        }

        echo "</table>";

    ?>
</body>
</html>