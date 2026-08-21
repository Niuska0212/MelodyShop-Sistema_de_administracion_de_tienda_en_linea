<?php
// Verificar si se proporcionó un ID de producto válido en la URL
if(isset($_GET['id_producto']) && !empty($_GET['id_producto'])) {
    // Conectar a MySQL
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Obtener el ID del producto desde la URL
    $id_producto = $_GET['id_producto'];

    // Consulta para obtener la información del producto
    $sql = "SELECT id, nombre, codigo, costo, stock, descripcion, archivo FROM productos WHERE id = $id_producto AND eliminado = 0";
    $resultado = $conexion->query($sql);

    // Verificar si se encontró el producto
    if ($resultado->num_rows > 0) {
        // Obtener los datos del producto
        $producto = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto - M</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 16px; /* Tamaño de letra base */
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .producto-info {
            width: 40%; /* Reducido el ancho del contenedor de la imagen */
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            margin-right: 20px; /* Añadido margen entre los contenedores */
            margin-bottom: 20px; /* Agregado margen inferior */
        }

        .producto-info img {
            width: 100%;
            border-radius: 5px;
        }

        .producto-datos {
            width: 50%; /* Aumentado el ancho del contenedor de los detalles del producto */
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            margin-bottom: 20px; /* Agregado margen inferior */
        }

        .producto-datos h2 {
            font-size: 24px; /* Tamaño de letra para el título */
            margin-bottom: 10px;
        }

        .producto-datos p {
            margin: 10px 0; /* Aumentado el espacio entre los párrafos */
            font-size: 18px; /* Tamaño de letra para el texto */
        }

        .boton-comprar {
            background-color: #f98eaa;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px; /* Tamaño de letra para el botón */
        }

        .cantidad {
            width: 60px;
            margin-right: 10px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
            font-size: 16px; /* Tamaño de letra para el campo de cantidad */
        }

        .boton-regresar {
            background-color: #f98eaa;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px; /* Tamaño de letra para el botón */
            margin-bottom: 20px; /* Agregado margen inferior */
        }

        .productos-similares {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .producto-similar {
            width: 30%; /* Ancho de cada producto similar */
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            box-sizing: border-box;
            text-align: center;
            position: relative; /* Agrega posición relativa para el botón */
        }

        .producto-similar img {
            width: 100%;
            border-radius: 5px;
        }

        .producto-similar .cantidad {
            width: 60px;
            margin-top: 10px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 50px;
            text-align: center;
            font-size: 16px; /* Tamaño de letra para el campo de cantidad */
        }

        .producto-similar .boton-comprar {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #f98eaa;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px; /* Tamaño de letra para el botón */
        }

        .producto-similar .acciones {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
        }

        .producto-similar .acciones .mensaje-no-disponible {
            color: red;
        }

        .producto-similar .acciones .cantidad {
            width: 40%;
            margin-bottom: 5px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
        }

        .producto-similar .acciones .boton-comprar {
            background-color: #f98eaa;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'menu_shop.php'; ?>
    
    <button class="boton-regresar" onclick="window.history.back()">Regresar a Productos</button>
    <div class="container">
        <div class="producto-info">
            <img src="/Proyecto/admin/productos/imagenes_productos/<?php echo $producto["archivo"]; ?>" alt="<?php echo $producto["nombre"]; ?>">
        </div>
        <div class="producto-datos">
            <h2><?php echo $producto["nombre"]; ?></h2>
            <p>Código: <?php echo $producto["codigo"]; ?></p>
            <p>Costo: $<?php echo $producto["costo"]; ?></p>
            <p>Stock Disponible: <?php echo $producto["stock"]; ?></p>
            <p><?php echo $producto["descripcion"]; ?></p>
            <?php if ($producto["stock"] > 0) { ?>
                <!-- Mostrar campo de cantidad y botón de compra solo si hay stock -->
                <div class="acciones">
                    <input type="number" class="cantidad" min="1" max="<?php echo $producto["stock"]; ?>" value="1">
                    <button class="boton-comprar" data-id="<?php echo $producto['id']; ?>">Comprar</button>
                </div>
            <?php } else { ?>
                <!-- Mostrar mensaje de no disponible si no hay stock -->
                <p class="mensaje-no-disponible">No disponible por el momento</p>
            <?php } ?>
        </div>
    </div>

    <h2 style="text-align: center; margin-top: 50px;">Productos Similares</h2>

    <div class="productos-similares">
        <!-- Aquí irán los productos similares -->
        <?php
        // Consulta para obtener 3 productos similares aleatorios
        $sql_similares = "SELECT id, nombre, codigo, stock, costo, archivo FROM productos WHERE eliminado = 0 AND id != {$producto['id']} ORDER BY RAND() LIMIT 3";
        $resultado_similares = $conexion->query($sql_similares);

        if ($resultado_similares->num_rows > 0) {
            // Iterar sobre los resultados de la consulta y mostrar los productos similares
            while ($row = $resultado_similares->fetch_assoc()) {
                ?>
                <div class="producto-similar">
                    
                <a href="detalle_producto.php?id_producto=<?php echo $row["id"]; ?>">
                            <img src="/Proyecto/admin/productos/imagenes_productos/<?php echo $row["archivo"]; ?>" alt="<?php echo $row["nombre"]; ?>">
                        </a>
                
                
                    <div>
                        <h3><?php echo $row["nombre"]; ?></h3>
                        <p>Código: <?php echo $row["codigo"]; ?></p>
                        <p>Costo: $<?php echo $row["costo"]; ?></p>
                    </div>
                    <?php if ($row["stock"] > 0) { ?>
                        <!-- Mostrar campo de cantidad y botón de compra solo si hay stock -->
                        <div class="acciones">
                            <input type="number" class="cantidad" min="1" max="<?php echo $row["stock"]; ?>" value="1">
                            <button class="boton-comprar" onclick="agregarAlCarrito(<?php echo $row['id']; ?>)">Comprar</button>
                        </div>
                    <?php } else { ?>
                        <!-- Mostrar mensaje de no disponible si no hay stock -->
                        <p>No disponible por el momento</p>
                    <?php } ?>
                </div>
                <?php
            }
        } else {
            echo "No se encontraron productos similares.";
        }
        ?>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Evento click para el botón de comprar
            $('.boton-comprar').click(function() {
                // Obtener el ID del producto y la cantidad seleccionada
                var idProducto = $(this).data('id');
                var cantidad = $(this).siblings('.max').val();
                // Realizar la solicitud AJAX para agregar el producto al carrito
                $.ajax({
                    url: 'pedidos_producto.php',
                    method: 'POST',
                    data: { id_producto: idProducto, cantidad: max },
                    success: function(response) {
                        // Mostrar mensaje de éxito
                        alert(response);
                    },
                    error: function(xhr, status, error) {
                        // Mostrar mensaje de error
                        alert('Error al agregar el producto al carrito.');
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>

</body>
</html>


<?php
    } else {
        // Si no se encontró el producto, mostrar un mensaje de error
        echo "No se encontró el producto solicitado.";
    }

    // Cerrar la conexión
    $conexion->close();
} else {
    // Si no se proporcionó un ID de producto válido en la URL, mostrar un mensaje de error
    echo "ID de producto no válido.";
}
?>
