<?php
include "data.php";

$categoriaSeleccionada="Todas";
$inventarioFiltrado=$inventario;

if(isset($_POST["filtrar"])){
    $categoriaSeleccionada = $_POST["categoria"];
    $inventarioFiltrado=[];
    foreach($inventario as $producto){
        if($categoriaSeleccionada=="Todas" || $producto["categoria"]
== $categoriaSeleccionada){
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
            <label for="categoria">Categoría:</label>
            <select name="categoria">
                <option value="Todas">Todas</option>
                <option value="Redes">Redes</option>
                <option value="Herramientas">Herramientas</option>
                <option value="Componentes">Componentes</option>
                <option value="Mobiliario">Mobiliario</option>
            </select>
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
            <th>Acción</th>
        </tr>

        <?php foreach($inventarioFiltrado as $producto):?>
            <tr>
                <td><?= $producto["nombre"] ?></td>
                <td><?= $producto["categoria"] ?></td>
                <td><?= $producto["stock"] ?></td>
                <td><?= $producto["estado"] ?></td>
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