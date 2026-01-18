<?
$menuSemanal = [
    "Lunes" => [
        "plato"  => "Lentejas con verduras",
        "imagen" => ".\assets\lentejas.jpg"
    ],
    "Martes" => [
        "plato"  => "Pasta boloñesa",
        "imagen" => "assets/pasta_bolonesa.jpg"
    ],
    "Miércoles" => [
        "plato"  => "Pollo al horno con patatas",
        "imagen" => "assets/pollo_horno.jpg"
    ],
    "Jueves" => [
        "plato"  => "Ensalada César",
        "imagen" => "assets/ensalada_cesar.jpg"
    ],
    "Viernes" => [
        "plato"  => "Pizza casera",
        "imagen" => "assets/pizza_casera.jpg"
    ],
    "Sábado" => [
        "plato"  => "Paella",
        "imagen" => "assets/paella.jpg"
    ],
    "Domingo" => [
        "plato"  => "Asado de carne",
        "imagen" => "assets/asado.jpg"
    ]
];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body {
            display: flex;
            align-items: center;
            flex-direction: column;
        }

        .menu-semanal {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-family: Arial, sans-serif;
        }

        .dia {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            width: 180px;
            text-align: center;
        }

        .dia img {
            max-width: 100%;
            height: auto;
            border-radius: 6px;
        }

        .dia h3 {
            margin: 8px 0 4px;
        }

        .dia p {
            margin: 0;
            font-weight: bold;
        }
    </style>


</head>
<body>
    
<h1>Menú semanal:</h1>
    <?php foreach($menuSemanal as $nombre=>$imagen): ?>
        <p><?=$plato;?></p>
        <img src=<?= $imagen?>  width="150" height="150"/>
    <?php endforeach;?>


</body>
</html>