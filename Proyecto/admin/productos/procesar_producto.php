<?php
// Verificar si se ha enviado el formulario de agregar producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    // Conectar a MySQL
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Obtener los datos del formulario
    $nombre = $_POST["nombre"];
    $codigo = $_POST["codigo"];
    $descripcion = $_POST["descripcion"];
    $costo = $_POST["costo"];
    $stock = $_POST["stock"];

    // Verificar si se ha subido un archivo y si se seleccionó un archivo
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Datos del archivo
        $file_name = $_FILES['imagen']['name']; // Nombre real del archivo
        $file_tmp = $_FILES['imagen']['tmp_name']; // Ruta temporal del archivo
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_encrypted_name = md5_file($file_tmp) . '.' . $ext; // Nombre encriptado del archivo
        
        // Mover el archivo a su ubicación final
        $target_dir = "imagenes_productos/";
        $target_file = $target_dir . $file_encrypted_name;
        
        if (move_uploaded_file($file_tmp, $target_file)) {
            $archivo_n = $file_name;
            $archivo = $file_encrypted_name;
        } else {
            echo "Error al mover el archivo.";
            exit(); // Salir del script si hay un error al mover el archivo
        }
    } else {
        // No se subió ninguna imagen, asignar valores por defecto para los campos de archivo_n y archivo
        $archivo_n = ""; // Puedes asignar un valor por defecto o dejarlo vacío según tu lógica
        $archivo = ""; // Puedes asignar un valor por defecto o dejarlo vacío según tu lógica
    }

    // Preparar la consulta para insertar un nuevo producto
    $sql = "INSERT INTO productos (nombre, codigo, descripcion, costo, stock, archivo_n, archivo) VALUES (?, ?, ?, ?, ?, ?, ?)";

    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("sssssss", $nombre, $codigo, $descripcion, $costo, $stock, $archivo_n, $archivo);

        // Ejecutar la sentencia
        if ($stmt->execute()) {
            // Redireccionar a donde sea necesario después de agregar el producto
            header("Location: productos_lista.php");
            exit(); // Es importante terminar el script después de la redirección
        } else {
            echo "Error al agregar el producto: " . $conexion->error;
        }

        // Cerrar la sentencia
        $stmt->close();
    } else {
        echo "Error al preparar la consulta: " . $conexion->error;
    }

    // Cerrar la conexión
    $conexion->close();
}
?>
