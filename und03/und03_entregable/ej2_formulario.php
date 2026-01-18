<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Formulario de acceso:</h3>
    <form action="ej2_procesar.php" method="post">
        <label for="nombre">Nombre:</label>
        <br>
        <input type="text" name="nombre" placeholder="Indica su nombre">
        <br><br>
        <label for="email">Email:</label>
        <br>
        <input type="email" name="email" placeholder="Indica su email">
        <br><br>
        <label for="telefono">Teléfono:</label>
        <br>
        <input type="text" name="telefono" placeholder="Indica su telefono">
        <br><br>
        <label for="contacto">Método de contacto preferido:</label>
        <br>
        <input type="radio" name="contacto" value="Email"> Email
        <br>
        <input type="radio" name="contacto" value="Telefono"> Teléfono
        <br><br>
        <label for="horario">Horario preferido:</label>
        <br>
        <input type="radio" name="horario" value="Mañana"> Mañana
        <br>
        <input type="radio" name="horario" value="Tarde"> Tarde
        <br>
        <input type="radio" name="horario" value="Indiferente"> Indiferente
        <br><br>
        <button type="submit"  name="enviado">Enviar</button>
    </form>
</body>
</html>
