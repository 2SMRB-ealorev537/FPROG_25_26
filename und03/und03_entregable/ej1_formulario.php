<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<h2>, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Fundamentos de programación:</h2>
        <form action="ej1_procesar.php" method="POST">
            <label for="nombre">Nombre:</label>
            <br>
            <input type="text" name="nombre" placeholder="Escriba su nombre...">
            <br><br>
            <label for="nota1">Nota RA1:</label>
            <br>
            <input type="number" name="number"
                min="0" max="10">
            <br>
                <label for="nota2">Nota RA2:</label>
            <br>
            <input type="number" name="number"
                min="0" max="10">
            <br>
                <label for="nota3">Nota RA3:</label>
            <br>
            <input type="number" name="number"
                min="0" max="10" step="1">
            <br>
                <label for="nota4">Nota RA4:</label>
            <br>
            <input type="number" name="number"
                min="0" max="10" tep="1">
            <br>
            
            <br>
            <button type="submit" name="enviado">Calcular</button>
        </form>


</body>
</html>