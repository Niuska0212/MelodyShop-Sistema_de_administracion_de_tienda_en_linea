<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Consulta para obtener todos los productos no eliminados
$sql_productos = "SELECT id, nombre, codigo, costo, stock, archivo FROM productos WHERE eliminado = 0";
$resultado_productos = $conexion->query($sql_productos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - MelodyShop</title>
    <style>
        /* Estilos para los productos */
        .productos-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 columnas con igual ancho */
            gap: 20px; /* Espacio entre los productos */
            margin-top: 20px;
        }

        .producto {
            width: calc(80% ); /* Ancho de cada producto */
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            box-sizing: border-box;
            text-align: center;

        }

        .producto img {
            width: 100%;
            border-radius: 5px;
        }

        .producto-info {
            padding-bottom: 10px;
        }

        .producto-info h3 {
            margin-top: 10px;
            font-size: 18px;
        }

        .producto-info p {
            margin: 5px 0;
        }

        .producto .acciones {
            padding-top: 10px;
        }

        .producto .acciones .mensaje-no-disponible {
            color: red;
        }

        .producto .acciones .cantidad {
            width: 60px;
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
            background-color: #e8789d; /* Cambia el color al pasar el mouse */
        }

    </style>
</head>
<body>
    <?php include 'menu_shop.php'; ?>

    <div class="productos-container">
        <!-- Aquí irán los productos -->
        <?php
        if ($resultado_productos->num_rows > 0) {
            // Iterar sobre los resultados de la consulta y mostrar los productos
            while ($row = $resultado_productos->fetch_assoc()) {
                ?>
                <div class="producto">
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
                            <!-- Formulario para enviar los datos al archivo pedidos_producto.php -->
                            <form id="form-<?php echo $row["id"]; ?>" class="formulario-compra" action="pedidos_producto.php" method="post">
                                <input type="hidden" name="id_producto" value="<?php echo $row["id"]; ?>">
                                <input type="hidden" name="precio" value="<?php echo $row["costo"]; ?>">
                                <input type="number" class="cantidad" name="cantidad" min="1" max="<?php echo $row["stock"]; ?>" value="1" required>
                                <button type="submit" class="boton-comprar">Comprar</button>
                            </form>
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
    $(document).ready(function() {
        // Agrega un evento de escucha para cada formulario de compra
        $('.formulario-compra').submit(function(event) {
            event.preventDefault(); // Evita el envío tradicional del formulario

            // Obtén los datos del formulario
            var formData = $(this).serialize();
            var cantidad = parseInt($(this).find('.cantidad').val());
            var stock = parseInt($(this).find('.cantidad').attr('max'));

            // Verifica que la cantidad no exceda el stock
            if (cantidad > stock) {
                alert('La cantidad seleccionada excede el stock disponible.');
                return; // Evita enviar el formulario si la cantidad es mayor que el stock
            }

            // Realiza la solicitud AJAX
            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                success: function(data) {
                    // Muestra la respuesta del servidor
                    console.log(data);
                    alert(data); // Puedes cambiar esto para mostrar la respuesta de forma más elegante
                },
                error: function(error) {
                    console.error('Error:', error);
                }
            });
        });
    });
    </script>

    <?php include 'footer.php'; ?>

</body>
</html>

<?php
// Cerrar la conexión
$conexion->close();
?>


