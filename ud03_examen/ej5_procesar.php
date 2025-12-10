<?php
if(isset($_POST["comprar"])){

    $errores = [];

    $productos = $_POST["productos"] ?? "";
    $number = $_POST["number"] ?? "";
    $modo = $_POST["modo"] ?? "";



 
    
    if(!$productos) $errores[] = "Debe seleccionar un producto";
    if(!$number) $errores[] = "Debe indicar una cantidad";
    if(!$modo) $errores[] = "Debes indicar un método de pago";

    if(empty($errores)){
        echo "<h2>¡Compra realizada con éxito!</h2>";
        echo "<h3>Resumen de la compra</h3>";
        echo "<h4>Producto: $productos<br><br>Precio unitario: <br><br>Cantidad: $number<br><br>Método de pago: $modo<br><br>Total a pagar: <h4>";
        echo "<a href='ej5_formulario.php'>Volver al formulario</a>";
    } else {
        foreach($errores as $e){
            echo "<p style='color:red;'>$e</p>";
        }
        echo "<a href='ej5_formulario.php'>Volver al formulario</a>";
    }
}
?>
