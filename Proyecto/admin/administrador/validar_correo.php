<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Verificar si se ha enviado el correo a verificar
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["correo"])) {
    // Sanitizar el correo para evitar inyecciones SQL
    $correo = $conexion->real_escape_string($_POST["correo"]);

    // Consulta para verificar si el correo existe en la base de datos y no está dado de baja
    $sql = "SELECT correo, eliminado FROM empleados WHERE correo = '$correo'";
    $resultado = $conexion->query($sql);

    // Verificar si se encontraron resultados
    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        if ($fila['eliminado'] == 1) {
            // El correo existe pero está dado de baja, se puede utilizar nuevamente
            echo "disponible";
        } else {
            // El correo existe y no está dado de baja
            echo "existe";
        }
    } else {
        // El correo no existe en la base de datos
        echo "no_existe";
    }

    // Liberar resultado y cerrar conexión
    $resultado->close();
    $conexion->close();
}
?>