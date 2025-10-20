<?php

$importe_total_ven= 24;
$comision= 30/100;
$total_a_cobrar= $importe_total_ven+$comision;

if ($comision > (20/100)) {echo"Comisión no permitida: supera el límite máximo";} 
else {echo "La comisión obtenida es $comision y el total a cobrar es $total_a_cobrar";}

?>



