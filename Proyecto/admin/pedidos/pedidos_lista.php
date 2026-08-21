<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include '../menu.php'; ?>
    <?php include '../sesion.php'; ?>
    <title>Listado de Pedidos</title>
    <!-- Estilos -->
    <style>
        body {
            text-align: center;
        }

        .tabla {
            width: 50%;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-collapse: collapse;
            overflow: hidden;
            max-height: 420px;
            overflow-y: auto;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
            box-shadow: 4px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .fila {
            background-color: #ffffff;
            display: table-row;
        }

        .fila.header {
            background-color: #007bff;
            color: white;
        }

        .columna {
            display: table-cell;
            padding: 8px;
            border-bottom: 1px solid #ddd;
            display: table-cell;
            text-align: center;
            vertical-align: middle;              
        }

        .columna.id {
            width: 10%;
        }

        .columna.fecha {
            width: 30%;
        }

        .columna.nombre-usuario {
            width: 30%;
        }

        .columna.ver-detalles {
            width: 30%;
        }

        .boton-ver-detalles {
            background-color: #a0d8ee;
            color: white;
            border: none;
            padding: 8px 10px;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }

        .boton-ver-detalles:hover {
            background-color: #54c1ef;
        }

        .fila.header {
            background-color: #a0d8ee;
            color: white;
        }
    </style>
</head>
<body>
<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Consulta para obtener solo los pedidos con estado_pedido = 1
$sql = "SELECT p.id AS id_pedido, p.fecha, e.nombre AS nombre_usuario 
        FROM pedidos p 
        INNER JOIN empleados e ON p.id_usuario = e.id 
        WHERE p.estado_pedido = 1";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $cantidad_pedidos = $result->num_rows;
    // Mostrar la tabla de pedidos si hay resultados
    echo "<h2>Listado de Pedidos ($cantidad_pedidos)</h2>";
    echo "<div class='tabla'>";
    echo "<div class='fila header'>";
    echo "<div class='columna id'>ID Pedido</div>";
    echo "<div class='columna fecha'>Fecha</div>";
    echo "<div class='columna nombre-usuario'>Nombre Usuario</div>";
    echo "<div class='columna ver-detalles'>Ver Detalles</div>";
    echo "</div>";
    
    // Mostrar cada fila de pedidos
    while($row = $result->fetch_assoc()) {        
        echo "<div class='fila'>";
        echo "<div class='columna id'>" . $row["id_pedido"] . "</div>";
        echo "<div class='columna fecha'>" . $row["fecha"] . "</div>";  
        echo "<div class='columna nombre-usuario'>" . $row["nombre_usuario"] . "</div>";  
        // Columna para ver detalles del pedido
        echo "<div class='columna ver-detalles'>
                <a href='detalles_pedidos.php?id_pedido=".$row["id_pedido"]."' class='boton-ver-detalles'>Ver Detalles</a>
            </div>";
        echo "</div>";
    }
    
    echo "</div>"; // Cierre de la tabla
} else {
    echo "No se encontraron pedidos con estado 1";
}

// Cerrar la conexión
$conexion->close();
?>
</body>
</html>
