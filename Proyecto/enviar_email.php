<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario y validarlos
    $nombre = filter_input(INPUT_POST, "nombre", FILTER_SANITIZE_STRING);
    $apellido = filter_input(INPUT_POST, "apellido", FILTER_SANITIZE_STRING);
    $correo = filter_input(INPUT_POST, "correo", FILTER_SANITIZE_EMAIL);
    $comentario = filter_input(INPUT_POST, "comentario", FILTER_SANITIZE_STRING);
    
    // Verificar que los datos son válidos
    if (!$nombre || !$apellido || !$correo || !$comentario) {
        echo "Por favor, completa todos los campos correctamente.";
        exit;
    }
    
    // Construir el mensaje de correo electrónico
    $destinatario = "niuskyart@gmail.com"; // Cambiar por tu dirección de correo electrónico
    $asunto = "Nuevo mensaje de contacto";
    $mensaje = "Nombre: $nombre $apellido\n";
    $mensaje .= "Correo Electrónico: $correo\n\n";
    $mensaje .= "Comentario:\n$comentario";
    
    // Encabezados adicionales
    $encabezados = "From: webmaster@example.com\r\n";
    $encabezados .= "Reply-To: $correo\r\n";
    $encabezados .= "X-Mailer: PHP/" . phpversion();
    
    // Enviar el correo electrónico
    $resultado = mail($destinatario, $asunto, $mensaje, $encabezados);
    
    if ($resultado) {
        echo "El mensaje ha sido enviado correctamente.";
    } else {
        echo "Error al enviar el mensaje. Por favor, inténtalo de nuevo más tarde.";
    }
} else {
    echo "Acceso denegado.";
}
?>
