<?php
if(isset($_POST["seleccionar"])){

    $errores = [];

    $primerplato = $_POST["primerplato"] ?? "";
    $segundoplato = $_POST["segundoplato"] ?? "";
    $postre = $_POST["postre"] ?? "";
    $modo = $_POST["modo"] ?? "";
    $cubiertos = $_POST["cubiertos"] ?? "";
 
    
    if(!$primerplato) $errores[] = "Debe seleccionar un plato";
    if(!$primerplato) $errores[] = "Debe seleccionar un plato";
    if(!$primerplato) $errores[] = "Debe seleccionar un plato";
    if(!$modo) $errores[] = "Debes indicar un modo de consumo";

    if(empty($errores)){
        echo "<h2>Menú seleccionado</h2>";
        echo "<h3>Primer plato: $primerplato<br><br>Segundo plato: $segundoplato<br><br>Postre: $postre<br><br>Modo: $modo<br><br>$cubiertos<h3>";
    } else {
        foreach($errores as $e){
            echo "<p style='color:red;'>$e</p>";
        }
        echo "<a href='ej3_formulario.php'>Volver al formulario</a>";
    }
}
?>
