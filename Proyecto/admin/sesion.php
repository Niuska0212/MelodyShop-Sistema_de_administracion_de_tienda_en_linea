<?php
// Iniciar la sesión si no está iniciada
if (!isset($_SESSION)) {
    session_start();
}

// Verificar si el usuario no ha iniciado sesión
if (!isset($_SESSION["nombre_usuario"])) {
    // Redirigir al usuario al index.php si no ha iniciado sesión
    header("Location: index.php");
    exit();
}
?>
