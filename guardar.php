<?php

include("conexion.php");

$tarea = $_POST['tarea'];

$sql = "INSERT INTO tareas(descripcion, estado)
VALUES('$tarea', 'Pendiente')";

mysqli_query($conexion, $sql);

header("Location: index.php");

?>