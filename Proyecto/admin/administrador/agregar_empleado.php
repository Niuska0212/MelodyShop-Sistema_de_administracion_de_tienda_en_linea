<?php
// Verificar si se ha enviado el formulario de agregar empleado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    // Conectar a MySQL
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Obtener los datos del formulario
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $correo = $_POST["correo"];
    $pass = $_POST["pass"];
    $rol = $_POST["rol"];
    $passEnc = md5($pass);  // Aplicar md5 a la contraseña

    // Variables para la imagen
    $archivo_n = '';
    $archivo_f = '';

    // Verificar si se ha subido un archivo
    if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        // Datos del archivo
        $file_name = $_FILES['foto']['name']; // Nombre real del archivo
        $file_tmp = $_FILES['foto']['tmp_name']; // Ruta temporal del archivo
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_encrypted_name = md5_file($file_tmp) . '.' . $ext; // Nombre encriptado del archivo
        
        // Mover el archivo a su ubicación final
        $target_dir = "fotos_perfil/";
        $target_file = $target_dir . $file_encrypted_name;
        
        if (move_uploaded_file($file_tmp, $target_file)) {
            $archivo_n = $file_name;
            $archivo_f = $file_encrypted_name;
        } else {
            echo "Error al mover el archivo.";
            exit(); // Salir del script si hay un error al mover el archivo
        }
    }

    // Preparar la consulta para insertar un nuevo empleado
    $sql = "INSERT INTO empleados (nombre, apellidos, correo, rol, pass, archivo_n, archivo_f) VALUES (?, ?, ?, ?, ?, ?, ?)";

    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("sssssss", $nombre, $apellidos, $correo, $rol, $passEnc, $archivo_n, $archivo_f);

        // Ejecutar la sentencia
        if ($stmt->execute()) {
            // Redireccionar de vuelta a index.php después de agregar el empleado
            header("Location: empleados_lista.php");
            exit(); // Es importante terminar el script después de la redirección
        } else {
            echo "Error al agregar empleado: " . $conexion->error;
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
