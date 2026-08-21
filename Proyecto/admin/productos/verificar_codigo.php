<?php
// Verificar si se ha enviado el código del producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["codigo"])) {
    // Conectar a MySQL
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Obtener el código del producto enviado desde el formulario
    $codigo = $_POST["codigo"];

    // Consultar si el código del producto ya existe en la base de datos y no está eliminado
    $sql = "SELECT COUNT(*) AS total FROM productos WHERE codigo = ? AND eliminado = 0";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $total = $row["total"];

    // Verificar si el código del producto ya está en uso y no está eliminado
    if ($total > 0) {
        echo "El código del producto ya está en uso.";
    } 

    // Cerrar la conexión
    $conexion->close();
}
?>
