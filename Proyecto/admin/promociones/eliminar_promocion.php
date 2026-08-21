<?php
// Verificar si se ha recibido el ID del producto a eliminar
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_promocion"])) {
    // Obtener el ID del producto a eliminar
    $id_promocion = $_POST["id_promocion"];
    
    // Conectar a la base de datos
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Preparar la consulta para actualizar el campo 'eliminado' a 1
    $sql = "UPDATE promociones SET eliminado = 1 WHERE id = ?";

    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("i", $id_promocion);

        // Ejecutar la sentencia
        if ($stmt->execute()) {
            // Si la eliminación fue exitosa, enviar una respuesta 'success'
            echo "success";
        } else {
            // Si hubo un error en la ejecución de la sentencia, enviar un mensaje de error
            echo "Error al eliminar el producto: " . $conexion->error;
        }

        // Cerrar la sentencia
        $stmt->close();
    } else {
        // Si hubo un error al preparar la consulta, enviar un mensaje de error
        echo "Error al preparar la consulta: " . $conexion->error;
    }

    // Cerrar la conexión
    $conexion->close();
} else {
    // Si no se recibió el ID del producto, enviar un mensaje de error
    echo "Error: No se recibió el ID del producto a eliminar.";
}
?>
