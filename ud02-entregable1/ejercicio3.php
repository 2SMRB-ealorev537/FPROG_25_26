<?php

$nota_ra1= 8;
$nota_ra2= 7;
$nota_ra3= 6;
$nota_ra4= 10;

$notafinal_ra1= $nota_ra1*0.2;
$notafinal_ra2= $nota_ra2*0.2;
$notafinal_ra3= $nota_ra3*0.3;
$notafinal_ra4= $nota_ra4*0.3;

$notafinal_curso= $notafinal_ra1+$notafinal_ra2+$notafinal_ra3+$notafinal_ra4;


if ($notafinal_curso >9.999) {echo "Increíble, has obtenido matrícula de honor, tienes un $notafinal_curso";}
elseif ($notafinal_curso >=5)
      {echo "Enhorabuena has aprobado el módulo Fundamentos de Programación con un $notafinal_curso";}

else {echo "Lo siento, no has superado fundamentos de programación, tienes un $notafinal_curso";}

?>