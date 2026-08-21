<?php

session_start();
// Verificar si se han enviado datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir datos del formulario
    $id_producto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];

    // Conectar a MySQL
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Establecer el ID del usuario
    //$id_usuario = 31;
    $id_usuario = $_SESSION['id_usuario'];
    if (!isset($_SESSION['id_usuario'])) {
        die("La ID del usuario no está establecida en la sesión.");
    }

    // Obtener id_pedido del cliente actual con status = 0
    $query = "SELECT id FROM pedidos WHERE id_usuario = $id_usuario AND estado_pedido = 0";
    $result = $conexion->query($query);

    if (!$result) {
        // Error en la consulta SQL
        die("Error en la consulta: " . $conexion->error);
    }

    // Obtener el ID del pedido abierto (ya sea existente o recién creado)
    if ($result->num_rows == 0) {
        // No hay un pedido abierto, crear uno nuevo
        $fecha = date('Y-m-d H:i:s');
        $insert_pedido = $conexion->query("INSERT INTO pedidos (fecha, id_usuario, estado_pedido) VALUES ('$fecha', $id_usuario, 0)");
        if (!$insert_pedido) {
            // Error al crear el nuevo pedido
            die("Error al crear un nuevo pedido: " . $conexion->error);
        }
        $id_pedido = $conexion->insert_id;
    } else {
        // Obtener el ID del pedido existente
        $row = $result->fetch_assoc();
        $id_pedido = $row['id'];
    }

    // Obtener precio del producto
    $query = "SELECT costo FROM productos WHERE id = $id_producto";
    $result = $conexion->query($query);

    if (!$result) {
        // Error en la consulta SQL
        die("Error en la consulta: " . $conexion->error);
    }

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $precio = $row['costo'];
    } else {
        // No se encontró el producto
        die("El producto con ID $id_producto no existe.");
    }

    // Verificar si el producto ya está en el pedido
    $query = "SELECT * FROM pedidos_productos WHERE id_pedido = $id_pedido AND id_producto = $id_producto";
    $result = $conexion->query($query);

    if (!$result) {
        // Error en la consulta SQL
        die("Error en la consulta: " . $conexion->error);
    }

    if ($result->num_rows > 0) {
        // El producto ya está en el pedido, actualizar la cantidad
        $row = $result->fetch_assoc();
        $cantidad_actual = $row['cantidad'];
        $cantidad_nueva = $cantidad_actual + $cantidad;
        $update_query = "UPDATE pedidos_productos SET cantidad = $cantidad_nueva WHERE id_pedido = $id_pedido AND id_producto = $id_producto";
        $result = $conexion->query($update_query);
        if (!$result) {
            // Error al actualizar la cantidad del producto
            die("Error al actualizar la cantidad del producto: " . $conexion->error);
        }
    } else {
        // El producto no está en el pedido, insertarlo
        $insert_query = "INSERT INTO pedidos_productos (id_pedido, id_producto, cantidad, precio) VALUES ($id_pedido, $id_producto, $cantidad, $precio)";
        $result = $conexion->query($insert_query);
        if (!$result) {
            // Error al insertar el producto en la tabla pedidos_productos
            die("Error al insertar el producto en la tabla pedidos_productos: " . $conexion->error);
        }
    }

    // Respuesta al usuario (puedes personalizar el mensaje según tus necesidades)
    echo "El producto se ha agregado al carrito correctamente.";

    // Cerrar la conexión
    $conexion->close();
}
?>
