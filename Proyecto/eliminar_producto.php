<?php
// Verificar si se recibió la solicitud POST con el ID del pedido a eliminar
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_pedido"])) {
    // Obtener el ID del pedido a eliminar del formulario
    $idPedido = $_POST["id_pedido"];

    // Conectar a la base de datos
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Consulta para eliminar el producto del carrito basado en su ID de pedido
    $sql_eliminar_producto = "DELETE FROM pedidos_productos WHERE id = ?";
    $declaracion = $conexion->prepare($sql_eliminar_producto);
    $declaracion->bind_param("i", $idPedido);

    // Ejecutar la consulta preparada
    if ($declaracion->execute()) {
        // Si la eliminación fue exitosa, devolver una respuesta 200 (OK)
        http_response_code(200);
    } else {
        // Si hubo un error durante la eliminación, devolver una respuesta 500 (Error interno del servidor)
        http_response_code(500);
        echo "Error al eliminar el producto del carrito: " . $conexion->error;
    }

    // Cerrar la conexión
    $conexion->close();
} else {
    // Si la solicitud no es de tipo POST o falta el ID del pedido, devolver un error 400 (Solicitud incorrecta)
    http_response_code(400);
    echo "Solicitud incorrecta. Falta el ID del pedido.";
}
?>
