<?php
   
        $alumnos = [

            "Juan Muñoz" => "1º DAM",
            "Ana Torres" => "2º DAM",
            "Sergio Molina" => "1º DAM",
            "Elena Díaz" => "2º DAM",
            "María López" => "2º SMR",
            "Pedro García" => "1º SMR",
            "Beatriz Cano" => "2º SMR",
            "David Navarro" => "1º SMR",
            "Carlos Ruiz" => "1º ASIR",
            "Lucía Romero" => "2º ASIR",
            "Antonio Gil" => "1º ASIR",
            "Paula Méndez" => "2º ASIR",






        ];

?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 3</title>
    </head>
    <body>

    <h1>INSTITUTO MARTÍNEZ MONTAÑÉS</h1>


    <?php foreach($alumnos as $nombre=>$curso):
        <p><?= $nombre; ?></p>

        if ($curso = "SMR"){

echo "<li>"Alumnos SMR"</li>";

}

}
        
    <?php endforeach;?>


        
    </body>
    </html>

       