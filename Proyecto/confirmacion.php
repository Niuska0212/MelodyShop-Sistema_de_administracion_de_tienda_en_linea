<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Consulta SQL para obtener los detalles del pedido que se está finalizando
$sql_detalles_pedido = "SELECT id_pedido, id_producto, cantidad FROM pedidos_productos WHERE id_pedido IN (SELECT id FROM pedidos WHERE estado_pedido = 0)";

// Ejecutar la consulta
$resultado_detalles_pedido = $conexion->query($sql_detalles_pedido);

// Verificar si se encontraron detalles de pedido
if ($resultado_detalles_pedido->num_rows > 0) {
    // Iterar sobre los detalles del pedido
    while ($detalle_pedido = $resultado_detalles_pedido->fetch_assoc()) {
        $id_producto = $detalle_pedido["id_producto"];
        $cantidad = $detalle_pedido["cantidad"];

        // Consulta SQL para obtener el stock disponible del producto
        $sql_stock_producto = "SELECT stock FROM productos WHERE id = $id_producto";

        // Ejecutar la consulta
        $resultado_stock_producto = $conexion->query($sql_stock_producto);

        // Verificar si se encontró el stock del producto
        if ($resultado_stock_producto->num_rows > 0) {
            $stock_producto = $resultado_stock_producto->fetch_assoc()["stock"];

            // Verificar si hay suficiente stock
            if ($cantidad > $stock_producto) {
                // Si no hay suficiente stock, mostrar un mensaje de error
                echo "No hay suficiente stock para el producto con ID $id_producto.";
                // Abortar el proceso
                exit();
            } else {
                // Si hay suficiente stock, restar la cantidad del producto del stock disponible
                $nuevo_stock = $stock_producto - $cantidad;

                // Consulta SQL para actualizar el stock del producto
                $sql_actualizar_stock = "UPDATE productos SET stock = $nuevo_stock WHERE id = $id_producto";

                // Ejecutar la consulta
                if ($conexion->query($sql_actualizar_stock) !== TRUE) {
                    // Si hay un error al actualizar el stock, mostrar un mensaje de error
                    echo "Error al actualizar el stock del producto con ID $id_producto: " . $conexion->error;
                    // Abortar el proceso
                    exit();
                }
            }
        } else {
            // Si no se encontró el stock del producto, mostrar un mensaje de error
            echo "No se encontró el stock del producto con ID $id_producto.";
            // Abortar el proceso
            exit();
        }
    }

    // Si se llega a este punto, significa que todos los productos tienen suficiente stock
    // Consulta SQL para actualizar el estado del pedido a 1
    $sql_actualizar_estado_pedido = "UPDATE pedidos SET estado_pedido = 1 WHERE estado_pedido = 0";

    // Ejecutar la consulta
    if ($conexion->query($sql_actualizar_estado_pedido) === TRUE) {
        echo "Estado del pedido actualizado correctamente";
    } else {
        echo "Error al actualizar el estado del pedido: " . $conexion->error;
    }
} else {
    // Si no se encontraron detalles de pedido, mostrar un mensaje de error
    echo "No se encontraron detalles de pedido.";
}

// Cerrar la conexión
$conexion->close();
?>
  