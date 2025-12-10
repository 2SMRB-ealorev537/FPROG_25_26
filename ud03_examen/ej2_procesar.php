<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 2</title>

    <h1>Tu nómina:</h1>
    <h2>Resultado</h2><br><br>
</head>
<body>
    <?php

        if(isset($_POST["calcular"])){
            $Sueldobase = $_POST["number1"];
            $Horaextra = $_POST["number2"];
            $Preciohora = $_POST["number3"];
        }


        
        $retencion= [$salariobruto-10/100];
        $salarioneto= [$salariobruto - $retencion];

        for($i>1; $i++){
            echo "Salario bruto: $salariobruto= [$Sueldobase + $Horaextra*$Preciohora]"
        }

       
    ?>

    </body>
</html>