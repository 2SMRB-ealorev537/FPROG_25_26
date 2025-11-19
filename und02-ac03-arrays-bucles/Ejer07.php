<?php

    $frigorifico= ["Leche", "Huevos", "Mantequilla", "Cerezas", "Yogures"];

            if(in_array ("Manzanas", $frigorifico))

               { echo "<p>No hay que comprar Manzanas </p>" ; }

            else 

                {echo "<p>No había Manzanas, he comprado. </p>";
                
                array_push($frigorifico , "Manzanas");
                
                
                }


?>

<!DOCTYPE html>

<head>
</head>

<body>

      <h3> Frigorífico: </h3>
      
     
    <?php foreach ($frigorifico as $producto): ?>

            <li><?= $producto ?> </li>

    <?php endforeach; ?>

    <p> <?= in_array("Manzanas" , $frigorifico) ? "He comprado manzanas"
    : "Aún no se han añadido las manzanas."; ?>

    </p>

</body>
</html>