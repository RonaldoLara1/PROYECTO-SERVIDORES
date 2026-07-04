<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Principal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1>Bienvenido <?php echo $_SESSION['username']; ?></h1>

    <br>

    <a href="usuarios/index.php" class="btn btn-primary">
        Administrar Usuarios
    </a>

    <a href="index.php" class="btn btn-danger">
        Cerrar Sesión
    </a>

</div>

</body>
</html>