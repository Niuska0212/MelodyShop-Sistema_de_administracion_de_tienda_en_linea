<?php
// Verificar si se ha enviado el formulario de edición
if(isset($_POST["id_promocion"])) {
    // Obtener los datos del formulario
    $id_promocion = $_POST["id_promocion"];
    $nombre = $_POST["nombre"];
    

    // Verificar si se ha subido un archivo de imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Datos del archivo
        $file_name = $_FILES['imagen']['name']; // Nombre real del archivo
        $file_tmp = $_FILES['imagen']['tmp_name']; // Ruta temporal del archivo
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_encrypted_name = md5_file($file_tmp) . '.' . $ext; // Nombre encriptado del archivo
        
        // Mover el archivo a su ubicación final
        $target_dir = "imagenes_promociones/";
        $target_file = $target_dir . $file_encrypted_name;
        
        if (move_uploaded_file($file_tmp, $target_file)) {
            // Conectar a MySQL
            $conexion = new mysqli("localhost", "root", "", "empresa");

            // Verificar la conexión
            if ($conexion->connect_error) {
                die("Error en la conexión: " . $conexion->connect_error);
            }

            // Preparar la consulta SQL para actualizar la promoción con imagen
            $sql = "UPDATE promociones SET nombre = ?, archivo_n = ?, archivo = ? WHERE id = ?";
            $stmt = $conexion->prepare($sql);

            if ($stmt) {
                // Vincular los parámetros
                $stmt->bind_param("sssi", $nombre, $file_name, $file_encrypted_name, $id_promocion);
                
                // Ejecutar la consulta
                if ($stmt->execute()) {
                    // La actualización se realizó correctamente
                    echo "success";
                } else {
                    // Hubo un error al ejecutar la consulta
                    echo "Error al actualizar la promoción: " . $conexion->error;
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
            echo "Error al mover el archivo.";
            exit(); // Salir del script si hay un error al mover el archivo
        }
    } else {
        // Solo se actualizan los datos sin modificar la imagen

        // Conectar a MySQL
        $conexion = new mysqli("localhost", "root", "", "empresa");

        // Verificar la conexión
        if ($conexion->connect_error) {
            die("Error en la conexión: " . $conexion->connect_error);
        }

        // Preparar la consulta SQL para actualizar la promoción sin imagen
        $sql = "UPDATE promociones SET nombre = ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);

        if ($stmt) {
            // Vincular los parámetros
            $stmt->bind_param("si", $nombre, $id_promocion);
            
            // Ejecutar la consulta
            if ($stmt->execute()) {
                // La actualización se realizó correctamente
                echo "success";
            } else {
                // Hubo un error al ejecutar la consulta
                echo "Error al actualizar la promoción: " . $conexion->error;
            }

            // Cerrar la sentencia
            $stmt->close();
        } else {
            // Error al preparar la consulta
            echo "Error al preparar la consulta: " . $conexion->error;
        }

        // Cerrar la conexión
        $conexion->close();
    }
} else {
    // No se recibieron datos del formulario
    echo "No se recibieron datos del formulario.";
}
?>
