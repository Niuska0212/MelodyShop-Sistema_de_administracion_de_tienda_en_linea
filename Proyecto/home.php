<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Consulta para obtener una promoción aleatoria
$sql = "SELECT nombre, archivo FROM promociones WHERE eliminado = 0 ORDER BY RAND() LIMIT 1";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    // Mostrar la imagen de la promoción aleatoria
    $fila = $resultado->fetch_assoc();
    $nombre_promocion = $fila["nombre"];
    $imagen_promocion = $fila["archivo"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - MelodyShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .promociones-container {
            width: 100%;
            height: 400px; /* Ajusta la altura según tu necesidad */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .promocion {
            max-width: 80%; /* Ancho máximo */
            max-height: 80%; /* Altura máxima */
            text-align: center;
            border: 2px solid pink; /* Agrega bordes rosas */
            border-radius: 10px; /* Borde redondeado */
            overflow: hidden; /* Oculta el desbordamiento de la imagen */
        }

        .promocion img {
            width: 50%;
            max-height: 100%; /* Altura máxima */
            object-fit: cover; /* Ajusta la imagen al contenedor */
        }

        .productos-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-top: 20px;
        }

        .producto {
            width: 65%;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            box-sizing: border-box;
            text-align: center;
            display: flex;
            flex-direction: column;
            position: relative; /* Agrega posición relativa para el botón */
        }

        .producto img {
            width: 100%;
            border-radius: 5px;
        }

        .producto-info {
            flex: 1;
            padding-bottom: 10px;
        }

        .producto-info p {
            margin: 5px 0;
        }

        .producto .acciones {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
        }

        .producto .acciones .mensaje-no-disponible {
            color: red;
        }

        .producto .acciones .cantidad {
            width: 40%;
            margin-bottom: 5px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
        }

        .producto .acciones .boton-comprar {
            background-color: #f98eaa;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .producto .acciones .boton-comprar:hover {
            background-color:
        }
        

        /* Estilos para organizar los productos en una cuadrícula de 3x2 */
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-gap: 20px;
            justify-items: center; /* Centra los elementos horizontalmente en la cuadrícula */
            align-items: center; /* Centra los elementos verticalmente en la cuadrícula */
        }
    </style>
</head>
<body>
    <?php include 'menu_shop.php'; ?>

    <div class="promociones-container">
        <div class="promocion">
            <!-- Aquí iría la imagen de la promoción -->
            <img src="/admin/promociones/imagenes_promociones/<?php echo $imagen_promocion; ?>" alt="Promoción">
        </div>
    </div>

    <div class="productos-container">
        <!-- Aquí irán los productos -->
        <div class="productos-grid">
            <?php
            // Consulta para obtener 6 productos aleatorios
            $sql_productos = "SELECT id, nombre, codigo, costo, stock, archivo FROM productos WHERE eliminado = 0 ORDER BY RAND() LIMIT 6";
            $resultado_productos = $conexion->query($sql_productos);

            if ($resultado_productos->num_rows > 0) {
                // Iterar sobre los resultados de la consulta y mostrar los productos
                while ($row = $resultado_productos->fetch_assoc()) {
                    ?>
                    <div class="producto" data-id="<?php echo $row['id']; ?>">
                        <div class="producto-info">
                            <a href="detalle_producto.php?id_producto=<?php echo $row["id"]; ?>">
                                <img src="../admin/productos/imagenes_productos/<?php echo $row["archivo"]; ?>" alt="<?php echo $row["nombre"]; ?>">
                            </a>
                            <h3><?php echo $row["nombre"]; ?></h3>
                            <p>Código: <?php echo $row["codigo"]; ?></p>
                            <p>Costo: $<?php echo $row["costo"]; ?></p>
                        </div>
                        <?php if ($row["stock"] > 0) { ?>
                            <div class="acciones">
                                <input type="number" class="cantidad" min="1" max="<?php echo $row["stock"]; ?>" value="1">
                                <!-- Agregar al carrito con la cantidad seleccionada -->
                                <button class="boton-comprar">Comprar</button>
                            </div>
                        <?php } else { ?>
                            <p class="mensaje-no-disponible">No disponible por el momento</p>
                        <?php } ?>
                    </div>
                    <?php
                }
            } else {
                echo "No se encontraron productos disponibles.";
            }
            ?>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Evento click para el botón de comprar
            $('.boton-comprar').click(function() {
                // Obtener el ID del producto y la cantidad seleccionada
                var idProducto = $(this).closest('.producto').data('id');
                var cantidad = $(this).closest('.producto').find('.cantidad').val();
                // Realizar la solicitud AJAX para agregar el producto al carrito
                $.ajax({
                    url: 'pedidos_producto.php',
                    method: 'POST',
                    data: { id_producto: idProducto, cantidad: cantidad },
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
    <script>
        $(document).ready(function() {
            // Función para cambiar la promoción cada 5 segundos
            function cambiarPromocion() {
                // Consulta para obtener una promoción aleatoria
                $.ajax({
                    url: 'cambiar_promocion.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#imagenPromocion').attr('src', data.imagen); // Actualiza la imagen de la promoción
                    },
                    error: function(xhr, status, error) {
                        console.error('Error al obtener la nueva promoción:', error);
                    }
                });
            }

            // Llama a la función cambiarPromocion cada 5 segundos
            setInterval(cambiarPromocion, 5000);
        });
    </script>

    <?php include 'footer.php'; ?>

</body>
</html>

<?php
}
// Cerrar la conexión
$conexion->close();
?>