<?php

$conexion = mysqli_connect(
"localhost",
"TU_USUARIO",
"TU_CONTRASEÑA",
"asistencia_db"
);

if(!$conexion){
die("Error de conexion");
}

?>
