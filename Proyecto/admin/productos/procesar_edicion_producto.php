<?php
// Verificar si se han recibido los datos del formulario de edición
if(isset($_POST["id_producto"], $_POST["nombre"], $_POST["codigo"], $_POST["descripcion"], $_POST["costo"], $_POST["stock"])) {
    // Obtener los datos del formulario
    $id_producto = $_POST["id_producto"];
    $nombre = $_POST["nombre"];
    $codigo = $_POST["codigo"];
    $descripcion = $_POST["descripcion"];
    $costo = $_POST["costo"];
    $stock = $_POST["stock"];

    // Variables para el archivo de imagen
    $file_name = "";
    $file_encrypted_name = "";

    // Verificar si se ha subido un archivo de imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Procesar el archivo de imagen
        $file_name = $_FILES['imagen']['name']; // Nombre real del archivo
        $file_tmp = $_FILES['imagen']['tmp_name']; // Ruta temporal del archivo
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_encrypted_name = md5_file($file_tmp) . '.' . $ext; // Nombre encriptado del archivo
        
        // Mover el archivo a su ubicación final
        $target_dir = "imagenes_productos/";
        $target_file = $target_dir . $file_encrypted_name;
        
        if (!move_uploaded_file($file_tmp, $target_file)) {
            // Error al mover el archivo
            echo "Error al mover el archivo.";
            exit();
        }
    }

    // Conectar a MySQL
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Preparar la consulta SQL para actualizar el producto
    $sql = "UPDATE productos SET nombre = ?, codigo = ?, descripcion = ?, costo = ?, stock = ?";

    // Verificar si se ha subido un archivo de imagen
    if (!empty($file_name)) {
        // Si se subió una nueva imagen
        $sql .= ", archivo_n = ?, archivo = ?";
    }

    $sql .= " WHERE id = ?";
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // Vincular los parámetros
        if (!empty($file_name)) {
            // Si se subió una nueva imagen
            $stmt->bind_param("sssssssi", $nombre, $codigo, $descripcion, $costo, $stock, $file_name, $file_encrypted_name, $id_producto);
        } else {
            // Si no se subió una nueva imagen
            $stmt->bind_param("sssssi", $nombre, $codigo, $descripcion, $costo, $stock, $id_producto);
        }
        
        // Ejecutar la consulta
        if ($stmt->execute()) {
            // La actualización se realizó correctamente
            echo "success";
        } else {
            // Hubo un error al ejecutar la consulta
            echo "Error al actualizar el producto: " . $conexion->error;
        }

        // Cerrar la sentencia
        $stmt->close();
    } else {
        // Error al preparar la consulta
        echo "Error al preparar la consulta: " . $conexion->error;
    }

    // Cerrar la conexión
    $conexion->close();
} else {
    // No se recibieron datos completos del formulario
    echo "No se recibieron todos los datos necesarios del formulario.";
}
?>
