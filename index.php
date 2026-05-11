<?php
include("conexion.php");

$consulta = "SELECT * FROM tareas";
$resultado = mysqli_query($conexion, $consulta);
$total = mysqli_num_rows($resultado);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Gestion de Tareas</title>
    <p style="text-align:center;">
Sistema básico desarrollado en PHP y MySQL
</p>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>Registro de Tareas</h1>
<p style="text-align:center;">
Total de tareas:
<?php echo $total; ?>
</p>
<form action="guardar.php" method="POST">

    <input type="text" name="tarea" placeholder="Ingrese tarea" required>

    <button type="submit">
        Guardar
    </button>

</form>

<table border="1">

<tr>
    <th>ID</th>
    <th>Tarea</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($fila = mysqli_fetch_array($resultado)){ ?>

<tr>

<td><?php echo $fila['id']; ?></td>

<td><?php echo $fila['descripcion']; ?></td>

<td>

<?php
if($fila['estado']=="Pendiente"){
    echo "<span style='color:red;'>Pendiente</span>";
}else{
    echo "<span style='color:green;'>Completado</span>";
}
?>

</td>

<td>

<a href="completar.php?id=<?php echo $fila['id']; ?>">
Completar
</a>

|<a href="eliminar.php?id=<?php echo $fila['id']; ?>"
onclick="return confirm('¿Desea eliminar esta tarea?')">
Eliminar
</a>



</td>

</tr>

<?php } ?>

</table>

</body>
</html>