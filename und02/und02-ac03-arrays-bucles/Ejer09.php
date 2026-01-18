<?php

    $numero= rand(1 , 50 );
    $contador= 0;

    for ($i= 1; $i <= $numero; $i++) {

        if($i % 2 == 0 ) {

            $contador++;
            echo "<p> $i </p>";

        }}

?> 