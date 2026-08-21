<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito 2/2</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
        }
        /* Estilos para la tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 10px;
        }
        th {
            background-color: #f2f2f2;
        }
        /* Estilos para los botones */
        .boton-regresar, .boton-finalizar {
            background-color: #f98eaa;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .boton-regresar:hover, .boton-finalizar:hover {
            background-color: #f0547f;
        }
        .error {
            color: red;
            font-size: 12px;
        }
    </style>
</head>
<body>
<?php include 'menu_shop.php'; ?>

<div class="container">
    <h2>Carrito 2/2</h2>
    <table>
        <thead>
        <tr>
            <th>Nombre del Producto</th>
            <th>Cantidad</th>
            <th>Costo</th>
            <th>Subtotal</th>
        </tr>
        </thead>
        <tbody>
        <?php
        // Conectar a MySQL
        $conexion = new mysqli("localhost", "root", "", "empresa");

        // Verificar la conexión
        if ($conexion->connect_error) {
            die("Error en la conexión: " . $conexion->connect_error);
        }

        // Consulta para obtener los datos de los productos del pedido
        $sql_productos_pedido = "SELECT p.id, p.id_producto, p.cantidad, p.precio, pr.nombre, pr.stock 
        FROM pedidos_productos p 
        INNER JOIN productos pr ON p.id_producto = pr.id
        INNER JOIN pedidos pe ON p.id_pedido = pe.id
        WHERE pe.estado_pedido = 0";
        $resultado_productos_pedido = $conexion->query($sql_productos_pedido);

        // Inicializar el total en 0
        $total = 0;

        // Generar las filas de la tabla
        if ($resultado_productos_pedido->num_rows > 0) {
            while ($producto = $resultado_productos_pedido->fetch_assoc()) {
                // Calcular el subtotal
                $subtotal = $producto["cantidad"] * $producto["precio"];
                // Agregar el subtotal al total
                $total += $subtotal;
                // Imprimir la fila de la tabla
                echo "<tr>";
                echo "<td>" . $producto["nombre"] . "</td>";
                echo "<td>" . $producto["cantidad"] . "</td>";
                echo "<td>$" . $producto["precio"] . "</td>";
                echo "<td class='subtotal'>$" . number_format($subtotal, 2) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay productos en el pedido.</td></tr>";
        }

        // Imprimir el total al final de la tabla
        echo "<tr>";
        echo "<td colspan='3' style='text-align: right;'><strong>Total:</strong></td>";
        echo "<td id='total'>$" . number_format($total, 2) . "</td>";
        echo "</tr>";

        // Cerrar la conexión
        $conexion->close();
        ?>
        </tbody>
    </table>
    <button class="boton-regresar" onclick="regresar()">Regresar</button>
    <button class="boton-finalizar" onclick="finalizar()">Finalizar</button>
    
</div>
    <!-- Aquí no incluyas el botón de continuar, ya que este es el último paso del carrito -->
</div>
<?php include 'footer.php'; ?>

<script>
    function regresar() {
        // Redirigir al usuario al carrito anterior
        window.location.href = "carrito1.php";
    }

    function finalizar() {
        // Realizar una solicitud AJAX al servidor para finalizar el proceso del carrito
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    // Cuando la solicitud se completa con éxito, redirige al usuario a la página de confirmación
                    alert("¡Pedido finalizado y agregado correctamente!");
                    window.location.href = "home.php";
                } else {
                    // En caso de error, muestra un mensaje de error
                    alert("Error al procesar el pedido.");
                }
            }
        };
        xhr.open("POST", "confirmacion.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.send();
    }
</script>
</body>
</html>
