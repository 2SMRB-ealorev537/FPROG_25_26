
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


?>