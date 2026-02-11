<?php

include "data.php";

$categorias = ["Todas", "Adultos", "Juvenil"];
$localidades = ["Todos", "Cádiz", "San Fernando","Chiclana", "Sevilla","Rota"];
$modalidades = ["Todos","Chirigota", "Comparsa", "Coro", "Cuarteto"];


$filtro_modalidad = "Todas";
$filtro_localidad = "Todas";
$filtro_categoria = "Todas";


$agrupacionesfiltrado = $agrupaciones;


if(isset($_POST["filtrar"])){

    $filtro_modalidad = $_POST["tipo"];
    $filtro_localidad = $_POST["localidad"];
    $filtro_categoria = $_POST["categoria"];

    $agrupacionesfiltrado = [];

    foreach($agrupaciones as $agrupacion){

        $coincidemodalidad = ($filtro_modalidad == "Todas" || 
                        $agrupacion["tipo"] == $filtro_modalidad);

        $coincidelocalidad = ($filtro_localidad == "Todas" || 
                        $agrupacion["localidad"] == $filtro_localidad);

        $coincidecategoria = ($filtro_categoria == "Todas" || 
                        $agrupacion["categoria"] == $filtro_categoria);

        if($coincidemodalidad && $coincidelocalidad && $coincidecategoria){
            $agrupacionesfiltrado[] = $agrupacion;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COAC - Carnaval de Cádiz</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenedor">
        <h1 class="titulo">Portal del Carnaval - COAC</h1>

        <h2 class="subtitulo">Filtrar Agrupaciones</h2>

        <!-- CAMBIO 2.1: FILTROS -->

        <div class="contenedor">
    <form method="POST" action="index.php">

    
        <label class= "eyiqueta" >Modalidad:</label>
        <select name="tipo">
            <?php foreach($modalidades as $modalidad): ?>
                <option value="<?= $modalidad ?>" 
                    <?= $modalidad == $filtro_modalidad ? "selected" : "" ?>>
                    <?= $modalidad ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>
        
        <label>Localidad:</label>
        <select name="localidad">
            <?php foreach($localidades as $localidad): ?>
                <option value="<?= $localidad ?>"
                    <?= $localidad == $filtro_localidad ? "selected" : "" ?>>
                    <?= $localidad ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <br><br>

        <label>Categoría:</label>
        <select name="categoria">
            <?php foreach($categorias as $categoria): ?>
                <option value="<?= $categoria ?>"
                    <?= $categoria == $filtro_categoria ? "selected" : "" ?>>
                    <?= $categoria ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br> <br>
                <button type="submit" class="boton" name="filtrar">Filtrar</button>
            </form>
        </div>

        <?php if(count($agrupacionesfiltrado)==0):?>
        <div class="mensaje-error">No hay agrupación seleccionada</div>
        <?php endif; ?>

        <!-- CAMBIO 1: Listado de agrupaciones -->
        <h2 class="subtitulo">Agrupaciones en el Falla</h2>

        <table class="tabla">
        <tr>
            <th>Nombre</th>
            <th>Modalidad</th>
            <th>Localidad</th>
            <th>Categoría</th>
            <th>Autores (Letra/Música)</th>
            <th>Puesto Anterior</th>
            <th>Acción</th>
        </tr>
        <?php foreach($agrupacionesfiltrado as $agrupacion):?>
            <tr>
                <td><?= $agrupacion["nombre"] ?></td>
                <td><?= $agrupacion["tipo"] ?></td>
                <td><?= $agrupacion["localidad"] ?></td>
                <td><?= $agrupacion["categoria"] ?></td>
                <td><?= $agrupacion["autor_letra"];?><?=$agrupacion["autor_musica"]?></td>
                <td><?= $agrupacion["puesto_anterior"] ?></td>
                
                <td>
                    <a class="boton" href="detalle.php?id=<?=$agrupacion["id"] ?>">Ver detalle</a>
                </td>
            </tr>
        <?php endforeach;?>
        </table>


      
    </div>

</body>

</html>