<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_empleado"])) {
    // Obtener el ID del empleado a eliminar
    $id_empleado = $_POST["id_empleado"];
    
    // Preparar la consulta para marcar al empleado como eliminado
    $sql = "UPDATE empleados SET eliminado = 1 WHERE id = ?";
    
    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);
    
    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("i", $id_empleado);
        
        // Ejecutar la sentencia
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Error al eliminar empleado: " . $conexion->error;
        }
        
        // Cerrar la sentencia
        $stmt->close();
    } else {
        echo "Error al preparar la consulta: " . $conexion->error;
    }
}

// Cerrar la conexión
$conexion->close();
?>