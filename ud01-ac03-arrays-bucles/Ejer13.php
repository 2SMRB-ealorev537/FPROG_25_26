<!DOCTYPE html>

<head>
   
    <title>Ejercicio 13 - Productos y precios</title>

    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }
        td, th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>
    
</head>

<body>

        <h3>Lista de productos y precios:</h3>

    <?php

        $productos = [

            "Pan" => 1.20,
            "Leche" => 0.90,
            "Huevos" => 2.50,
            "Queso" => 3.80,
            "Mantequilla" => 1.75,
            "Yogur" => 1.10
    ];

            echo "<table>";
            echo "<tr> <th> Producto </th> <th> Precio (€) </th> </tr>";

        foreach ($productos as $producto => $precio) {

             echo "<tr><td>$producto</td><td>$precio €</td></tr>";
            }

            echo "</table>";

    ?>

</body>
</html>