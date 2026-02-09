<?php
include "data.php";


$categorias = ["Todas", "Redes", "Herramientas", "Componentes", "Mobiliario"];
$estados = ["Todos", "Disponible", "En reparación", "Prestado"];

$categoriaSeleccionada = "Todas";
$estadoSeleccionado = "Todos";

$inventarioFiltrado = $inventario;


if(isset($_POST["filtrar"])){

    $categoriaSeleccionada = $_POST["categoria"];
    $estadoSeleccionado = $_POST["estado"];

    $inventarioFiltrado = [];

    foreach($inventario as $producto){

        $coincideCategoria = ($categoriaSeleccionada == "Todas" || 
                              $producto["categoria"] == $categoriaSeleccionada);

        $coincideEstado = ($estadoSeleccionado == "Todos" || 
                           $producto["estado"] == $estadoSeleccionado);

        if($coincideCategoria && $coincideEstado){
            $inventarioFiltrado[] = $producto;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario SMR</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

    <h1>Inventario del aula SMR</h1>

    <div class="filtro">
    <form method="POST" action="index.php">

    
        <label>Categoría:</label>
        <select name="categoria">
            <?php foreach($categorias as $categoria): ?>
                <option value="<?= $categoria ?>" 
                    <?= $categoria == $categoriaSeleccionada ? "selected" : "" ?>>
                    <?= $categoria ?>
                </option>
            <?php endforeach; ?>
        </select>

    
        <label>Estado:</label>
        <select name="estado">
            <?php foreach($estados as $estado): ?>
                <option value="<?= $estado ?>"
                    <?= $estado == $estadoSeleccionado ? "selected" : "" ?>>
                    <?= $estado ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br> <br>

        <button type="submit" name="filtrar">Filtrar</button>

    </form>
</div>

    <?php if(count($inventarioFiltrado)==0):?>
        <div class="mensaje">No hay productos para esa categoría</div>
    <?php endif; ?>
    <table>
        <tr>
            <th>Nombre</th>
            <th>Categoria</th>
            <th>Stock</th>
            <th>Estado</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Acción</th>
        </tr>

        <?php foreach($inventarioFiltrado as $producto):?>
            <tr>
                <td><?= $producto["nombre"] ?></td>
                <td><?= $producto["categoria"] ?></td>
                <td><?= $producto["stock"] ?></td>
                <td><?= $producto["estado"] ?></td>
                <td><?= $producto["marca"] ?></td>
                <td><?= $producto["modelo"] ?></td>
                
                <td>
                    <a class="boton" href="detalle.php?id=<?=
$producto["id"] ?>">Ver detalle</a>
                </td>
            </tr>
        <?php endforeach;?>
    </table>

</div>

</body>
</html>