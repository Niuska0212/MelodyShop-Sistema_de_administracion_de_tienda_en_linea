<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Consulta SQL para verificar si hay algún pedido abierto
$sql_verificar_pedido = "SELECT COUNT(*) AS total_pedidos FROM pedidos WHERE estado_pedido = 0";

// Ejecutar la consulta
$resultado = $conexion->query($sql_verificar_pedido);

if ($resultado->num_rows > 0) {
    // Obtener el número de pedidos abiertos
    $fila = $resultado->fetch_assoc();
    $total_pedidos = $fila['total_pedidos'];
    
    // Si hay al menos un pedido abierto, envía la respuesta 'hay_productos'
    if ($total_pedidos > 0) {
        echo 'hay_productos';
    } else {
        // Si no hay pedidos abiertos, envía la respuesta 'no_hay_productos'
        echo 'no_hay_productos';
    }
} else {
    // Si no se encuentran resultados, envía la respuesta 'no_hay_productos'
    echo 'no_hay_productos';
}

// Cerrar la conexión
$conexion->close();
?>
