<?php

    $notas= [7.5, 9.0, 6.3, 8.2, 5.5];

        print_r ($notas);
        
            echo "<hr>";

        sort ($notas);

        print_r($notas);

            echo "<hr>";

        rsort ($notas);

        print_r($notas);

            echo "<hr>"; 

        $a= $notas;
        
        $b= array_sum($a);

        $c= $b/count($notas);

        echo "$c";


?>

        
        

