<?php

    $agenda = [

        "dentista" => 12,
        "reunión" => 10,

    ];

    var_dump ($agenda);

        echo "<hr>";

    $agenda["dentista"]=16;

    var_dump ($agenda);

        echo "<hr>";

    unset($agenda["dentista"]);

    var_dump ($agenda);

        echo "<hr>";

?>


