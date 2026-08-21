<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conexion = new mysqli("localhost", "root", "", "empresa");

    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    $id_empleado = $_POST["id_empleado"];
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $correo = $_POST["correo"];
    $rol = $_POST["rol"];
    $pass = $_POST["pass"]; // Nota: Este campo no se debería enviar en claro por motivos de seguridad
    $passEnc = md5($pass); // Encriptar la contraseña con MD5

    // Procesar la imagen de perfil si se proporciona una nueva
    if ($_FILES['foto']['size'] > 0) {
        $foto_name = $_FILES['foto']['name']; // Nombre real del archivo
        $foto_tmp = $_FILES['foto']['tmp_name']; // Ruta temporal del archivo
        $foto_extension = pathinfo($foto_name, PATHINFO_EXTENSION); // Extensión del archivo
        $foto_enc = md5_file($foto_tmp) . '.' . $foto_extension; // Nombre encriptado del archivo con extensión
        $target_dir = "fotos_perfil/";
        $target_file = $target_dir . $foto_enc; // Ruta completa del archivo
        
        if (move_uploaded_file($foto_tmp, $target_file)) {
            // Actualizar los datos con la nueva foto de perfil
            $sql = "UPDATE empleados SET nombre=?, apellidos=?, correo=?, rol=?, pass=?, archivo_n=?, archivo_f=? WHERE id=?";
            $stmt = $conexion->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sssssssi", $nombre, $apellidos, $correo, $rol, $passEnc, $foto_name, $foto_enc, $id_empleado);
                if ($stmt->execute()) {
                    echo "success";
                } else {
                    echo "Error al actualizar los datos del empleado: " . $conexion->error;
                }
                $stmt->close();
            } else {
                echo "Error al preparar la consulta: " . $conexion->error;
            }
        } else {
            echo "Error al mover el archivo a la carpeta de destino.";
        }
    } else {
        // Si no se proporciona una nueva foto, actualizar los demás datos sin cambiar la foto
        $sql = "UPDATE empleados SET nombre=?, apellidos=?, correo=?, rol=?, pass=? WHERE id=?";
        $stmt = $conexion->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("sssssi", $nombre, $apellidos, $correo, $rol, $passEnc, $id_empleado);
            if ($stmt->execute()) {
                echo "success";
            } else {
                echo "Error al actualizar los datos del empleado: " . $conexion->error;
            }
            $stmt->close();
        } else {
            echo "Error al preparar la consulta: " . $conexion->error;
        }
    }

    $conexion->close();
} else {
    echo "Acceso no autorizado.";
}
?>
