<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<h2>, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Selecciona la información:</h2>
    <form action="ej1_procesar.php" method="POST">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" placeholder="Escriba su nombre...">
        <br>
        <label for="rol">Rol:</label>
        <br>
        <input type="radio" name="rol" value="Alumno"> Alumno
        <br>
        <input type="radio" name="rol" value="Profesor"> Profesor
        <br>


        <button type="submit" name="enviado">Enviar</button>
    </form>


</body>
</html>
