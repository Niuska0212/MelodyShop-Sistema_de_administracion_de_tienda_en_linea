<?php
session_start();

// Verificar si el usuario ha iniciado sesión y el nombre de usuario está establecido en la sesión
if (!isset($_SESSION["nombre_usuario"])) {
    // Si el usuario no ha iniciado sesión o el nombre de usuario no está establecido, redirigir al formulario de inicio de sesión
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'menu.php'; ?>
    <title>Bienvenido</title>
</head>
<body>
    <h2>Bienvenido al sistema, <?php echo $_SESSION["nombre_usuario"]; ?></h2>
    <p>Esta es la página de bienvenida.</p>
</body>
</html>
