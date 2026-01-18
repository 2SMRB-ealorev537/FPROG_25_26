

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

        table {
            border-collapse: collapse;
            width: 60%;
            font-family: Arial, sans-serif;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #222;
            color: white;
        }

        img {
            width: 80px;
        }
    </style>
</head>
<body>

<h3>OFERTAS BLACK FRIDAY</h3>


<table>
        <Thead>
            <tr>
                <th>Producto</th>
                <th>Precio €</th>
                <th>Imagen</th>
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
            
            <?php endforeach?>
        </tbody>
    </table>

</body>
</html>

