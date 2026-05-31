<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$taller = $_POST['taller'];
$grupo = $_POST['grupo'];
$estado = $_POST['estado'];

$sql = "INSERT INTO asistencia_talleres
(nombre, taller, grupo, estado)
VALUES
('$nombre','$taller','$grupo','$estado')";

if(mysqli_query($conexion,$sql)){
echo "Registro guardado";
}else{
echo "Error";
}

?>
