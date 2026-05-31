<?php

include("conexion.php");

$sql = "SELECT * FROM asistencia_talleres";

$resultado = mysqli_query($conexion,$sql);

$datos = "";

while($fila=mysqli_fetch_array($resultado)){

$datos .=
"ID: ".$fila['id'].
"\nNombre: ".$fila['nombre'].
"\nTaller: ".$fila['taller'].
"\nGrupo: ".$fila['grupo'].
"\nEstado: ".$fila['estado'].
"\nFecha: ".$fila['fecha_registro'].
"\n------------------\n";
}

echo $datos;

?>
