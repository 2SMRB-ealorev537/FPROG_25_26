<?php

$web= "https://www.infojobs.net";

echo "https://www.infojobs.net";
echo "<br>";

$fin= substr($web, -4);
switch ($fin)
{case ".com": 
echo "Web internacional";
break;
default:
echo "Web local o desconocida";
break;}



?>