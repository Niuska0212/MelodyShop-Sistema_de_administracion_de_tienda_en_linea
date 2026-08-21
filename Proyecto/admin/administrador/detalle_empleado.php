<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Obtener el ID del empleado desde la URL
$id_empleado = $_GET["id_empleado"];

// Consulta para obtener los detalles del empleado
$sql = "SELECT nombre, apellidos, correo, rol, eliminado, archivo_f FROM empleados WHERE id = ?";
$stmt = $conexion->prepare($sql);

if ($stmt) {
    // Vincular los parámetros
    $stmt->bind_param("i", $id_empleado);
    
    // Ejecutar la consulta
    $stmt->execute();
    
    // Obtener el resultado
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        // Mostrar los detalles del empleado
        $row = $result->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Detalles del Empleado</title>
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
                    color: #c27cb5;
                }
                
                p {
                    margin-bottom: 10px;
                }
                
                button {
                    background-color: #c27cb5;
                    color: #fff;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: background-color 0.3s;
                }
                
                button:hover {
                    background-color: #a3629f;
                }

                /* Estilo para la imagen */
                .employee-image {
                    max-width: 200px; /* Anchura máxima */
                    max-height: 200px; /* Altura máxima */
                    border-radius: 50%; /* Hace que la imagen sea redonda */
                    object-fit: cover; /* Mantiene la relación de aspecto de la imagen */
                    border: 2px solid #c27cb5; /* Agrega un borde a la imagen */
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="details">
                    <h2>Detalles del Empleado</h2>
                    <p>Nombre: <?php echo $row["nombre"] . " " . $row["apellidos"]; ?></p>
                    <p>Correo: <?php echo $row["correo"]; ?></p>
                    <p>Rol: <?php echo ($row["rol"] == 1 ? "Gerente" : "Ejecutivo"); ?></p>
                    <p>Status: <?php echo ($row["eliminado"] == 0 ? "Activo" : "Inactivo"); ?></p>
                    
                    <!-- Botón para regresar al listado de empleados -->
                    <button onclick="window.location.href='empleados_lista.php'">Regresar</button>
                </div>
                <div class="image">
                    <?php
                    // Mostrar la imagen del empleado si está disponible
                    if (!empty($row["archivo_f"])) {
                        $foto_path = "fotos_Perfil/" . $row["archivo_f"];
                        echo "<img src='$foto_path' alt='Foto de perfil' class='employee-image'>";
                    } else {
                        echo "<p>No hay foto de perfil disponible</p>";
                    }
                    ?>
                </div>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "No se encontraron detalles para este empleado";
    }
    
    // Cerrar la consulta
    $stmt->close();
} else {
    echo "Error al preparar la consulta: " . $conexion->error;
}

// Cerrar la conexión
$conexion->close();
?>
