<?php
include 'data.php';

$productoEncontrado = null;

/* =========================
   RECIBIR ID POR URL
========================= */

if(isset($_GET["id"])){

    $id = $_GET["id"];

    foreach($inventario as $producto){
        if($producto["id"] == $id){
            $productoEncontrado = $producto;
            break;
        }
    }
}

/* =========================
   PROCESAR FORMULARIO
========================= */

if(isset($_POST["solicitar"])){

    $nombre = $_POST["nombre"];
    $curso = $_POST["curso"];
    $correo = $_POST["correo"];
    $cantidad = $_POST["cantidad"];
    $fecha = $_POST["fecha"];

    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Confirmación</title>
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
    <div class="container">

        <h2>Solicitud realizada correctamente</h2>

        <p><strong>Producto:</strong> <?= $productoEncontrado["nombre"] ?></p>
        <p><strong>Alumno:</strong> <?= $nombre ?></p>
        <p><strong>Curso:</strong> <?= $curso ?></p>
        <p><strong>Correo:</strong> <?= $correo ?></p>
        <p><strong>Cantidad:</strong> <?= $cantidad ?></p>
        <p><strong>Fecha de devolución:</strong> <?= $fecha ?></p>

        <br>
        <a class="boton" href="index.php">Volver al inventario</a>

    </div>
    </body>
    </html>
    <?php
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Solicitar préstamo</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

<?php if(!$productoEncontrado): ?>

    <p class="mensaje">Producto no encontrado</p>
    <a class="boton" href="index.php">Volver</a>

<?php else: ?>

    <h2>Solicitar préstamo</h2>

    <p><strong>Producto:</strong> <?= $productoEncontrado["nombre"] ?></p>

    <form method="POST">

        <label>Nombre del alumno:</label>
        <input type="text" name="nombre" required>

        <br><br>

        <label>Curso:</label>
        <select name="curso" required>
            <option value="1º SMR">1º SMR</option>
            <option value="2º SMR">2º SMR</option>
        </select>

        <br><br>

        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <br><br>

        <label>Cantidad a solicitar:</label>
        <input type="number" name="cantidad" min="1" max="<?= $productoEncontrado["stock"] ?>" required>

        <br><br>

        <label>Fecha de devolución prevista:</label>
        <input type="date" name="fecha" required>

        <br><br>

        <button type="submit" name="solicitar">
            Confirmar solicitud
        </button>

    </form>

    <br>
    <a class="boton" href="index.php">Cancelar</a>

<?php endif; ?>

</div>

</body>
</html>



