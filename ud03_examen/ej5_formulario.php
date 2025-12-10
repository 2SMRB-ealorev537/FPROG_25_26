<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 5</title>
</head>
<body>
<h2>Tienda de informática</h2>
<form action="ej5_procesar.php" method="POST">

    <label>Productos:</label><br>
    <select name= "productos">
        <option value="">Selecciona</option>
        <option value="Ratón">Ratón- 12€</option>
        <option value="Teclad">Teclado - 20€</option>
        <option value="Monitor">Monitor - 150€</option>
    </select><br><br>

    <label>Cantidad de artículos:</label><br>
    <input type="number" name="number"><br><br>

    <label>Método de pago</label><br>
    <input type="radio" name="modo" value="Tarjeta"> Tarjeta <br>
    <input type="radio" name="modo" value="Paypal"> Paypal <br>
    <br><br>

    <button type="submit" name="comprar">Comprar</button>

</form>
</body>
</html>