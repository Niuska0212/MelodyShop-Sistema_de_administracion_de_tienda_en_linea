<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Obtener el ID del producto desde la URL
$id_producto = $_GET["id_producto"];

// Consulta para obtener los detalles del producto
$sql = "SELECT nombre, codigo, descripcion, stock, archivo FROM productos WHERE id = ?";
$stmt = $conexion->prepare($sql);

if ($stmt) {
    // Vincular los parámetros
    $stmt->bind_param("i", $id_producto);
    
    // Ejecutar la consulta
    $stmt->execute();
    
    // Obtener el resultado
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        // Mostrar los detalles del producto
        $row = $result->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Detalles del Producto</title>
            <?php include '../sesion.php'; ?>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f4f4f4;
                    padding: 20px;
                }
                
                .container {
                    max-width: 800px;
                    margin: 0 auto;
                    background-color: #fff;
                    border-radius: 10px;
                    padding: 20px;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                    display: flex;
                }
                
                .details {
                    flex: 1;
                    padding-right: 20px;
                }
                
                .image {
                    flex: 1;
                    text-align: center;
                }
                
                h2 {
                    color: #f98eaa;
                }
                
                p {
                    margin-bottom: 10px;
                }
                
                button {
                    background-color: #f98eaa;
                    color: #fff;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: background-color 0.3s;
                }
                
                button:hover {
                    background-color: #f62e70;
                }

                /* Estilo para la imagen */
                .product-image {
                    max-width: 550px; /* Anchura máxima */
                    max-height: 200px; /* Altura máxima */
                    border-radius: 5px; /* Borde redondeado */
                    object-fit: cover; /* Ajustar la imagen al contenedor */
                    border: 2px solid #f98eaa; /* Borde de color azul */
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="details">
                    <h2>Detalles del Producto</h2>
                    <p>Nombre: <?php echo $row["nombre"]; ?></p>
                    <p>Código: <?php echo $row["codigo"]; ?></p>
                    <p>Descripción: <?php echo $row["descripcion"]; ?></p>
                    <p>Estado: <?php echo ($row["stock"] == 0 ? "No disponible" : "Disponible"); ?></p>
                    
                    <!-- Botón para regresar al listado de productos -->
                    <button onclick="window.location.href='productos_lista.php'">Regresar</button>
                </div>
                <div class="image">
                    <?php
                    // Mostrar la imagen del producto si está disponible
                    if (!empty($row["archivo"])) {
                        // Aquí puedes ajustar la ruta base de las imágenes según tu estructura de archivos
                        $imagen_path = "imagenes_productos/" . $row["archivo"];
                        echo "<img class='product-image' src='$imagen_path' alt='Imagen del producto' class='product-image'>";
                    } else {
                        echo "<p>No hay imagen disponible</p>";
                    }
                    ?>
                </div>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "No se encontraron detalles para este producto";
    }
    
    // Cerrar la consulta
    $stmt->close();
} else {
    echo "Error al preparar la consulta: " . $conexion->error;
}

// Cerrar la conexión
$conexion->close();
?>
