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

$response = array(); // Array para almacenar la respuesta

if ($resultado->num_rows > 0) {
    // Obtener los datos de la promoción
    $fila = $resultado->fetch_assoc();
    $nombre_promocion = $fila["nombre"];
    $imagen_promocion = $fila["archivo"];
    
    // Construir la URL completa de la imagen
    $imagen_url = "/Proyecto/admin/promociones/imagenes_promociones/" . $imagen_promocion;
    
    // Almacenar la URL de la imagen en la respuesta
    $response['imagen'] = $imagen_url;
} else {
    $response['error'] = "No se encontraron promociones disponibles.";
}

// Devolver la respuesta como JSON
header('Content-Type: application/json');
echo json_encode($response);

// Cerrar la conexión
$conexion->close();
?>
