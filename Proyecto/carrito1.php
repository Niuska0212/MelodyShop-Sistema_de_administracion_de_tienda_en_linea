
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito 1/2</title>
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
        .boton-eliminar, .boton-continuar {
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
        .boton-eliminar:hover, .boton-continuar:hover {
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
    <h2>Carrito 1/2</h2>
    <div id="error-message" class="error" style="display: none;"></div>
    <table>
        <thead>
        <tr>
            <th>Nombre del Producto</th>
            <th>Cantidad</th>
            <th>Costo</th>
            <th>Subtotal</th>
            <th>Acciones</th>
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

        // Consulta para obtener los datos de los productos del pedido con estado_pedido = 0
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
                echo "<td><input type='number' class='cantidad' min='1' max='" . $producto["stock"] . "' value='" . $producto["cantidad"] . "' data-precio='" . $producto["precio"] . "'></td>";
                echo "<td>$" . $producto["precio"] . "</td>";
                echo "<td class='subtotal'>$" . number_format($subtotal, 2) . "</td>";
                echo "<td><button class='boton-eliminar' onclick='eliminarProducto(" . $producto["id"] . ")'>Eliminar</button></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No hay productos en el pedido.</td></tr>";
        }

        // Imprimir el total al final de la tabla
        echo "<tr>";
        echo "<td colspan='3' style='text-align: right;'><strong>Total:</strong></td>";
        echo "<td id='total' colspan='2'>$" . number_format($total, 2) . "</td>";
        echo "</tr>";

        // Cerrar la conexión
        $conexion->close();
        ?>
        </tbody>
    </table>

    <button class="boton-continuar" onclick="verificarPedido()">Continuar</button>

</div>
<?php include 'footer.php'; ?>

<script>
    function verificarPedido() {
    // Realizar una solicitud AJAX para verificar si hay algún pedido abierto
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                // Si la respuesta indica que hay productos en el pedido, redirige al usuario a carrito2.php
                if (xhr.responseText.trim() === 'hay_productos') {
                    window.location.href = "carrito2.php";
                } else {
                    // Si no hay productos en el pedido, muestra un mensaje de error
                    alert("Agrega al menos un producto al carrito antes de continuar.");
                }
            } else {
                // En caso de error, muestra un mensaje de error
                alert("Error al verificar el pedido.");
            }
        }
    };
    xhr.open("POST", "verificar_pedido.php", true); // Nombre del archivo PHP para verificar el pedido
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send();
}

    document.addEventListener("DOMContentLoaded", function() {
        var cantidadInputs = document.querySelectorAll('.cantidad');

        cantidadInputs.forEach(function(input) {
            input.addEventListener('input', function() {
                var cantidad = parseInt(this.value);
                var precio = parseFloat(this.getAttribute('data-precio'));
                var subtotalElement = this.parentElement.nextElementSibling.nextElementSibling; // Mover dos columnas a la derecha para llegar al subtotal
                var subtotal = cantidad * precio;
                subtotalElement.textContent = "$" + subtotal.toFixed(2);

                actualizarTotal();
            });
        });
    });
    function actualizarTotal() {
        var subtotales = document.querySelectorAll('.subtotal');
        var total = 0;
        subtotales.forEach(function(subtotal) {
            total += parseFloat(subtotal.textContent.replace("$", ""));
        });
        document.getElementById('total').textContent = "$" + total.toFixed(2);

        // Actualizar la cantidad en la base de datos cuando se modifique en el carrito
        var cantidadInputs = document.querySelectorAll('.cantidad');
        cantidadInputs.forEach(function(input) {
            input.addEventListener('input', function() {
                var idPedido = this.dataset.idPedido;
                var nuevaCantidad = parseInt(this.value);
                actualizarCantidadEnDB(idPedido, nuevaCantidad);
            });
        });
    }


    function eliminarProducto(idPedido) {
        if (confirm("¿Estás seguro de que quieres eliminar este producto del carrito?")) {
            // Enviar una solicitud AJAX para eliminar el producto del carrito
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // Recargar la página después de eliminar el producto
                    location.reload();
                }
            };
            xhr.open("POST", "eliminar_producto.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.send("id_pedido=" + idPedido);
        }
    }

    function actualizarCarrito() {
        // Aquí puedes enviar una solicitud AJAX para actualizar la base de datos con las cantidades modificadas
        // Después de actualizar, redirige al usuario a carrito2.php
        //alert("Actualización del carrito y redireccionamiento a carrito2.php");
        window.location.href = "carrito2.php";
    }

    document.addEventListener("DOMContentLoaded", function() {
    var cantidadInputs = document.querySelectorAll('.cantidad');
    var errorMessage = document.getElementById('error-message');

    cantidadInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            var cantidad = parseInt(this.value);
            var stockDisponible = parseInt(this.getAttribute('max')); // Obtener el stock disponible desde el atributo max
            var precio = parseFloat(this.getAttribute('data-precio'));
            var subtotalElement = this.parentElement.nextElementSibling.nextElementSibling; // Mover dos columnas a la derecha para llegar al subtotal

            // Verificar si la cantidad ingresada es mayor que el stock disponible
            if (cantidad > stockDisponible) {
                errorMessage.textContent = "¡La cantidad ingresada excede el stock disponible!";
                errorMessage.style.display = 'block'; // Mostrar el mensaje de error
                this.value = stockDisponible; // Establecer la cantidad al máximo disponible
                cantidad = stockDisponible; // Actualizar la cantidad al máximo disponible
            } else {
                errorMessage.style.display = 'none'; // Ocultar el mensaje de error si la cantidad es válida
            }

            var subtotal = cantidad * precio;
            subtotalElement.textContent = "$" + subtotal.toFixed(2);

            actualizarTotal();
        });
    });
});


</script>
</body>
</html>
