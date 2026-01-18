<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 3</title>
</head>
<body>
<h2>Comida del día</h2>
<form action="ej3_procesar.php" method="POST">

    <label>Primer plato:</label><br>
    <select name= "primerplato">
        <option value="">Selecciona</option>
        <option value="Ensalada mixta">Ensalada mixta</option>
        <option value="Sopa de verduras">Sopa de verduras</option>
        <option value="Pasta con tomate">Pasta con tomate</option>
    </select><br><br>

    <label>Segundo plato:</label><br>
    <select name= "segundoplato">
        <option value="">Selecciona</option>
        <option value="Pollo a la plancha">Pollo a la plancha</option>
        <option value="Pescado al horno">Pescado al horno</option>
        <option value="Hamburguesa casera">Hamburguesa casera</option>
    </select><br><br>


    <label>Postre:</label><br>
    <select name= "postre">
        <option value="">Selecciona</option>
        <option value="Fruta fresca">Fruta fresca</option>
        <option value="Yogurt natural">Yogurt natural</option>
        <option value="Flan casero">Flan casero</option>
    </select><br><br>


    <!-- // Modo de consumo  -->

    <input type="radio" name="modo" value="Tomar aquí"> Tomar aquí<br>
    <input type="radio" name="modo" value="Para llevar"> Para llevar<br>
    <br><br>

    <!-- // Cubiertos   -->
    <input type="checkbox" name="cubiertos" value="Necesito cubiertos"> Necesito cubiertos<br><br>
    
    <button type="submit" name="seleccionar">Seleccionar menú</button>
</form>
</body>
</html>