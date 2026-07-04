<?php
require_once("../dbcon.php");

$sql = "SELECT * FROM usuarios";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>CRUD Usuarios</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Administración de Usuarios</h3>

</div>

<div class="card-body">

<a href="crear.php" class="btn btn-success mb-3">
➕ Agregar Usuario
</a>

<table class="table table-striped table-hover text-center">

<thead class="table-dark">

<tr>

<th>#</th>
<th>Nombre</th>
<th>Apellido P.</th>
<th>Apellido M.</th>
<th>Usuario</th>
<th>Rol</th>
<th>Estatus</th>
<th>Medio</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php

$contador = 1;

while($fila = $resultado->fetch_assoc()){

?>

<tr>

<td><?= $contador++; ?></td>

<td><?= $fila['nombre']; ?></td>

<td><?= $fila['apellidopaterno']; ?></td>

<td><?= $fila['apellidomaterno']; ?></td>

<td><?= $fila['username']; ?></td>

<td><?= $fila['rol']; ?></td>

<td><?= $fila['estatus']; ?></td>

<td><?= $fila['medio']; ?></td>

<td>

<a href="editar.php?id=<?= $fila['id']; ?>" class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar.php?id=<?= $fila['id']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('¿Deseas eliminar este usuario?')">
Eliminar
</a>

</td>

</tr>

<?php
}

if($resultado->num_rows == 0){
?>

<tr>

<td colspan="9">
No existen usuarios registrados.
</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>