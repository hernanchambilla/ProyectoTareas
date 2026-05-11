<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "UPDATE tareas
SET estado='Completado'
WHERE id='$id'";

mysqli_query($conexion, $sql);

header("Location: index.php");

?>