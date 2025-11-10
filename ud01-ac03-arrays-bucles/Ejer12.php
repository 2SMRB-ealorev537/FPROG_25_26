<!DOCTYPE html>

<head>
    
    <title>Ejercicio 12 - Alumnos aprobados</title>

</head>

<body>

    <h3>Alumnos aprobados:</h3>

<?php
   
        $alumnos = [

            "Ana" => 8,
            "Carlos" => 5,
            "Sofía" => 9.1,
            "María" => 8.9,
            "Marta" => 4,
            "Jorge" => 3
        ];

        echo "<ul>";

        foreach ($alumnos as $nombre => $nota) {

            if ($nota >= 5) {

             echo "<li>$nombre - Nota: $nota</li>";

            }
    }

            echo "</ul>";

    ?>
</body>
</html>