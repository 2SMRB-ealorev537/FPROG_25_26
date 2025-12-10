✅ 1. Contador de positivos, negativos y ceros
<?php
$positivos = 0;
$negativos = 0;
$ceros = 0;

for($i=0; $i<15; $i++){
    $num = rand(-10,10);
    echo "$num<br>";

    if($num > 0){
        $positivos++;
    } elseif($num < 0){
        $negativos++;
    } else {
        $ceros++;
    }
}

echo "<br>Positivos: $positivos";
echo "<br>Negativos: $negativos";
echo "<br>Ceros: $ceros";
?>


✅ 2. Sumar solo números pares de un array
<?php
$nums = [3, 4, 7, 8, 10];
$suma = 0;

foreach($nums as $n){
    if($n % 2 == 0){
        $suma += $n;
    }
}

echo "Suma de pares: $suma";
?>


✅ 3. Media y máximo de un array
<?php
$notas = [5, 8, 9, 7, 4];

$media = array_sum($notas) / count($notas);
$max = max($notas);

echo "Media: $media<br>";
echo "Nota más alta: $max";
?>


✅ 4. Tabla de multiplicar con HTML + PHP
<?php
$numero = 7; // ejemplo

echo "<table border='1'>";
echo "<tr><th>$numero x N</th><th>Resultado</th></tr>";

for($i=1; $i<=10; $i++){
    echo "<tr><td>$numero x $i</td><td>".$numero*$i."</td></tr>";
}

echo "</table>";
?>


✅ 5. Formulario con validación avanzada
📄 formulario.php
<form action="procesar.php" method="post">
    <input type="text" name="nombre" placeholder="Nombre"><br><br>
    <input type="number" name="edad" placeholder="Edad"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <button type="submit" name="enviar">Enviar</button>
</form>

📄 procesar.php
<?php
if(isset($_POST["enviar"])){
    $errores = [];
    $nombre = $_POST["nombre"];
    $edad = $_POST["edad"];
    $email = $_POST["email"];

    if(strlen($nombre) < 3) $errores[] = "Nombre demasiado corto";
    if($edad < 0) $errores[] = "Edad inválida";
    if(strpos($email, "@") === false) $errores[] = "Email inválido";

    if(empty($errores)){
        echo "Datos correctos";
    } else {
        foreach($errores as $e){
            echo $e."<br>";
        }
    }
}
?>


✅ 6. Contador de letras y dígitos
<?php
$texto = "Hola123 Mundo45";
$letras = 0;
$digitos = 0;

for($i=0; $i<strlen($texto); $i++){
    if(ctype_alpha($texto[$i])) $letras++;
    if(ctype_digit($texto[$i])) $digitos++;
}

echo "Letras: $letras<br>";
echo "Dígitos: $digitos";
?>


✅ 7. Juego de adivinar número con intentos
<?php
$secreto = rand(1,20);
$intentos = [5,12,18,7,20];

$acertado = false;

foreach($intentos as $index => $n){
    if($n == $secreto){
        echo "¡Acertaste en el intento ".($index+1)."!<br>";
        $acertado = true;
        break;
    }
}

if(!$acertado){
    echo "No acertaste. Número secreto: $secreto";
}
?>


✅ 8. Clasificación por rangos (edad)
<?php
$edades = [12, 25, 34, 60, 8, 19];
$niños = [];
$adultos = [];
$mayores = [];

foreach($edades as $e){
    if($e < 18){
        $niños[] = $e;
    } elseif($e <= 59){
        $adultos[] = $e;
    } else {
        $mayores[] = $e;
    }
}

echo "Niños: "; print_r($niños);
echo "<br>Adultos: "; print_r($adultos);
echo "<br>Mayores: "; print_r($mayores);
?>


✅ 9. Filtrar productos caros
<?php
$productos = ["Camiseta"=>15, "Pantalón"=>25, "Sudadera"=>35];

echo "<ul>";
foreach($productos as $p => $precio){
    if($precio > 20){
        echo "<li>$p: $precio €</li>";
    }
}
echo "</ul>";
?>


✅ 10. Contador de palabras en una frase
<?php
$frase = "Aprendiendo PHP paso a paso";
$palabras = str_word_count($frase);

echo "Frase: $frase<br>";
echo "Número de palabras: $palabras";
?>




FORMULARIOS 
🔹 Formulario 1: Registro de usuario con validación avanzada
Objetivo:
Pedir: nombre, email, contraseña, edad, género, intereses.


Validar:


Nombre mínimo 3 caracteres


Contraseña mínima 6 caracteres


Edad ≥ 18


Email con @


Al menos un interés seleccionado


📄 registro.php
<!DOCTYPE html>
<html>
<head>
    <title>Registro de Usuario</title>
</head>
<body>
<h2>Formulario de Registro</h2>
<form action="registro_procesar.php" method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" placeholder="Tu nombre"><br><br>

    <label>Email:</label>
    <input type="email" name="email" placeholder="Tu email"><br><br>

    <label>Contraseña:</label>
    <input type="password" name="pass" placeholder="Contraseña"><br><br>

    <label>Edad:</label>
    <input type="number" name="edad" placeholder="Edad"><br><br>

    <label>Género:</label><br>
    <input type="radio" name="genero" value="Hombre"> Hombre<br>
    <input type="radio" name="genero" value="Mujer"> Mujer<br>
    <input type="radio" name="genero" value="Otro"> Otro<br><br>

    <label>Intereses:</label><br>
    <input type="checkbox" name="intereses[]" value="Deporte"> Deporte<br>
    <input type="checkbox" name="intereses[]" value="Música"> Música<br>
    <input type="checkbox" name="intereses[]" value="Viajar"> Viajar<br><br>

    <button type="submit" name="registrar">Registrarse</button>
</form>
</body>
</html>

📄 registro_procesar.php
<?php
if(isset($_POST["registrar"])){

    $errores = [];

    $nombre = $_POST["nombre"] ?? "";
    $email = $_POST["email"] ?? "";
    $pass = $_POST["pass"] ?? "";
    $edad = $_POST["edad"] ?? "";
    $genero = $_POST["genero"] ?? "";
    $intereses = $_POST["intereses"] ?? [];

    if(strlen($nombre) < 3) $errores[] = "Nombre demasiado corto";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido";
    if(strlen($pass) < 6) $errores[] = "Contraseña muy corta";
    if($edad < 18) $errores[] = "Debes ser mayor de edad";
    if(empty($genero)) $errores[] = "Selecciona un género";
    if(empty($intereses)) $errores[] = "Selecciona al menos un interés";

    if(empty($errores)){
        echo "<h2>Registro exitoso</h2>";
        echo "Nombre: $nombre<br>Email: $email<br>Edad: $edad<br>Género: $genero<br>";
        echo "Intereses: ".implode(", ", $intereses);
    } else {
        foreach($errores as $e){
            echo "<p style='color:red;'>$e</p>";
        }
        echo "<a href='registro.php'>Volver al formulario</a>";
    }
}
?>


🔹 Formulario 2: Encuesta de satisfacción
Objetivo:
Pedir: nombre, email, puntuación (1-5), comentarios, aceptar términos.


Validar:


Nombre y email obligatorios


Puntuación obligatoria y entre 1 y 5


Términos aceptados


📄 encuesta.php
<!DOCTYPE html>
<html>
<head>
    <title>Encuesta de Satisfacción</title>
</head>
<body>
<h2>Encuesta de Satisfacción</h2>
<form action="encuesta_procesar.php" method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre"><br><br>

    <label>Email:</label>
    <input type="email" name="email"><br><br>

    <label>Puntuación (1-5):</label>
    <select name="puntuacion">
        <option value="">Selecciona</option>
        <option value="1">1 - Muy mal</option>
        <option value="2">2 - Mal</option>
        <option value="3">3 - Regular</option>
        <option value="4">4 - Bien</option>
        <option value="5">5 - Excelente</option>
    </select><br><br>

    <label>Comentarios:</label><br>
    <textarea name="comentarios" cols="30" rows="4"></textarea><br><br>

    <input type="checkbox" name="terminos" value="1"> Acepto los términos y condiciones<br><br>

    <button type="submit" name="enviar">Enviar encuesta</button>
</form>
</body>
</html>

📄 encuesta_procesar.php
<?php
if(isset($_POST["enviar"])){

    $errores = [];

    $nombre = $_POST["nombre"] ?? "";
    $email = $_POST["email"] ?? "";
    $puntuacion = $_POST["puntuacion"] ?? "";
    $comentarios = $_POST["comentarios"] ?? "";
    $terminos = $_POST["terminos"] ?? 0;

    if(empty($nombre)) $errores[] = "Nombre obligatorio";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido";
    if(empty($puntuacion) || $puntuacion < 1 || $puntuacion > 5) $errores[] = "Selecciona una puntuación válida";
    if(!$terminos) $errores[] = "Debes aceptar los términos";

    if(empty($errores)){
        echo "<h2>Encuesta enviada correctamente</h2>";
        echo "Nombre: $nombre<br>Email: $email<br>Puntuación: $puntuacion<br>Comentarios: $comentarios";
    } else {
        foreach($errores as $e){
            echo "<p style='color:red;'>$e</p>";
        }
        echo "<a href='encuesta.php'>Volver al formulario</a>";
    }
}
?>
