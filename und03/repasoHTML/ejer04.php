<?php


$productos = [
    "Camiseta" => 15,
    "Pantalón" => 25,
    "Zapatillas" => 45,
    "Gorra" => 12,
    "Sudadera" => 30
];
$total=0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 30px auto;
        }
        th, td {
            border: 1px solid #666;
            padding: 10px;
        }
        th {
            background-color: #eee;
        }
        tfoot td {
            font-weight: bold;
            background-color: #f5f5f5;
        }    
</style>
</head>
<body>
    <h2>Lista de productos</h2>


    <table>
        <Thead>
            <tr>
                <th>Producto</th>
                <th>Precio €</th>
                <th>¿Caro?</th>
            </tr>
        </Thead>
        <tbody>
            <?php foreach($productos as $produ=>$precio):?>
                <tr>
                    <td><?= $produ ?></td>
                    <td><?= $precio ?></td>
                    <td>
                        <?php if($precio >20): ?>
                            Sí
                        <?php else:?>
                            No
                        <?php endif;?>
                    </td>


                </tr>
                <?php $total = $total + $precio ?>
            <?php endforeach?>
        </tbody>
    </table>
    <p> El total de los productos es: <?= $total ?> € </p>


</body>
</html>
