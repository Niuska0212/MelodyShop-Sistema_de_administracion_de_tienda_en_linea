<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include '../menu.php'; ?>
    <?php include '../sesion.php'; ?>
    <title>Detalles del Pedido</title>
    <!-- Estilos CSS -->
    <style>
        /* Estilos para el contenedor */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            
            flex-direction: column;
        }

        /* Estilos para la tabla */
        table {
            width: 90%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        /* Estilos para el botón de regreso */
        .boton-regresar {
            background-color: #fefcac;
            color: black;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
        }

        .boton-regresar:hover {
            background-color: #A65c18;
            color: white;
        }

        /* Estilos para el total */
        .total {
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Inicializar el total
$total = 0;

// Obtener el id_pedido de la URL
if(isset($_GET['id_pedido'])) {
    $id_pedido = $_GET['id_pedido'];
    // Consulta para obtener los productos asociados con el id_pedido
    $sql_productos_pedido = "SELECT pp.id_producto, pp.cantidad, pp.precio, pr.nombre AS nombre_producto, pr.descripcion, pr.costo, pr.archivo
    FROM pedidos_productos pp 
    INNER JOIN productos pr ON pp.id_producto = pr.id 
    WHERE pp.id_pedido = $id_pedido";

    $resultado_productos_pedido = $conexion->query($sql_productos_pedido);

    if ($resultado_productos_pedido === false) {
        // Manejar el error de consulta SQL
        echo "Error en la consulta SQL: " . $conexion->error;
    } else {
        // Verificar si se encontraron productos asociados con el pedido
        if ($resultado_productos_pedido->num_rows > 0) {
            // Mostrar una tabla con los detalles de los productos
            echo "<h3>Productos en el Pedido:</h3>";
            echo "<table>";
            echo "<thead><tr><th>Imagen</th><th>Nombre</th><th>Precio Unitario</th><th>Cantidad</th><th>Subtotal</th><th>Descripción</th></tr></thead>";
            echo "<tbody>";
            while($producto = $resultado_productos_pedido->fetch_assoc()) {
                echo "<tr>";
                // Mostrar la imagen del producto (puedes ajustar el tamaño según necesites)
                echo "<td><img src='/admin/productos/imagenes_productos/{$producto['archivo']}' alt='{$producto['nombre_producto']}' style='max-width: 100px; max-height: 100px;'></td>";
                echo "<td>{$producto['nombre_producto']}</td>";
                echo "<td>{$producto['precio']}</td>";
                echo "<td>{$producto['cantidad']}</td>";
                
                // Calcular el subtotal
                $subtotal = $producto['cantidad'] * $producto['precio'];
                $total += $subtotal; // Sumar al total
                
                echo "<td>{$subtotal}</td>"; // Mostrar el subtotal
                
                echo "<td>{$producto['descripcion']}</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";

            // Mostrar el total
            echo "<div class='total'>Total: {$total}</div>";
        } else {
            // No se encontraron productos asociados con este pedido
            echo "<p>No se encontraron productos asociados con este pedido.</p>";
        }
    }

} else {
    echo "<p>No se encontró ningún pedido con el ID proporcionado.</p>";
}
?>
<!-- Botón de regreso -->
<a href="pedidos_lista.php" class="boton-regresar">Regresar</a>

<?php
// Cerrar la conexión
$conexion->close();
?>
</div>
</body>
</html>
