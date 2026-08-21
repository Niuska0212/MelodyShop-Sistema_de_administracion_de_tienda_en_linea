<?php
session_start();

// Verificar si se ha enviado el formulario de inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    // Conectar a MySQL
    $conexion = new mysqli("localhost", "root", "", "empresa");

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }

    // Obtener los datos del formulario
    $correo = $_POST["correo"];
    $pass = $_POST["pass"];
    $passEnc = md5($pass);  // Aplicar md5 a la contraseña

    // Preparar la consulta para buscar el usuario en la base de datos
    $sql = "SELECT * FROM usuarios WHERE correo = ? AND pass = ? AND eliminado = 0";

    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("ss", $correo, $passEnc);

        // Ejecutar la sentencia
        $stmt->execute();

        // Obtener el resultado
        $result = $stmt->get_result();

        // Verificar si se encontró un usuario
        if ($result->num_rows == 1) {
            // Obtener los datos del usuario
            $usuario = $result->fetch_assoc();
            // Establecer el nombre del usuario en la sesión
            $_SESSION['nombre_usuario'] = $usuario['nombre']; // O el campo que contiene el nombre en tu base de datos
            // Redirigir al usuario a la página de bienvenida
            $_SESSION['id_usuario'] = $usuario['id']; 
            echo json_encode(array("success" => true, "redirect" => "home.php"));
        } else {
            // Devolver mensaje de error
            echo json_encode(array("success" => false, "message" => "Correo o contraseña incorrectos"));
        }

        // Cerrar el resultado
        $result->close();

        // Cerrar la sentencia
        $stmt->close();
    } else {
        // Devolver mensaje de error
        echo json_encode(array("success" => false, "message" => "Error al preparar la consulta: " . $conexion->error));
    }

    // Cerrar la conexión
    $conexion->close();
}
?>
