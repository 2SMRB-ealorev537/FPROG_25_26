<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 2</title>
</head>
<body>
<h2>Cálculo de Nómina</h2>
<form action="ej2_procesar.php" method="POST">
    <label>Sueldo base (€):</label><br>
    <input type="number" name="number1" placeholder="€" ><br><br>

    <label>Horas extras:</label><br>
    <input type="number" name="number2"><br><br>

    <label>Precio por hora extra (€):</label><br>
    <input type="number" name="number3" placeholder="€" ><br><br>

    <button type="submit" name="calcular">Calcular</button>
</form>
</body>
</html>