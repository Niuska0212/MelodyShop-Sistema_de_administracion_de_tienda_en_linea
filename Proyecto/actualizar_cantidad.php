<?php
// Verificar si se reciben los datos esperados
if(isset($_POST['id']) && isset($_POST['nueva_cantidad'])) {
    // Obtener los datos del formulario
    $idProducto = $_POST['id'];
    $nuevaCantidad = $_POST['nueva_cantidad'];

    // Conectar a la base de datos
    $conexion = new mysqli("localhost", "usuario", "contraseña", "nombre_base_de_datos");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Preparar la consulta para actualizar la cantidad
    $sql_actualizar_cantidad = "UPDATE pedidos_productos SET cantidad = ? WHERE id_producto = ?";
    $stmt = $conexion->prepare($sql_actualizar_cantidad);

    // Verificar si la preparación de la consulta fue exitosa
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conexion->error);
    }

    // Vincular los parámetros y ejecutar la consulta
    $stmt->bind_param("ii", $nuevaCantidad, $idProducto);
    $stmt->execute();

    // Verificar si la actualización fue exitosa
    if ($stmt->affected_rows > 0) {
        // La actualización fue exitosa
        echo "Cantidad actualizada correctamente";
    } else {
        // No se pudo actualizar la cantidad
        echo "Error al actualizar la cantidad";
    }

    // Cerrar la conexión y liberar los recursos
    $stmt->close();
    $conexion->close();
} else {
    // Datos incompletos
    echo "Error: Faltan datos en la solicitud";
}
?>
