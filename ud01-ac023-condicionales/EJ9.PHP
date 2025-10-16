<?php


$archivo = "foto.png";

$extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

if ($extension == "jpg" || $extension == "png") {echo "Es una imagen";
echo "<br>";


echo '<img src="assets/icono_imagen.png" alt="Icono Imagen">';} elseif ($extension == "pdf" || $extension == "doc")
{echo "Es un documento";
echo "<br>";
echo '<img src="assets/icono_documento.png" alt="Icono Documento">';}
else {echo "Tipo desconocido.<br>";
echo '<img src="assets/icono_desconocido.png" alt="Icono Desconocido">';}


?>