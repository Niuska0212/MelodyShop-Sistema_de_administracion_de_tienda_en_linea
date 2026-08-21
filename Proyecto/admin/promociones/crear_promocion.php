<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Promocion</title>
    <script src="../jquery-3.3.1.min.js"></script> <!-- Agrega jQuery -->
    <?php include '../sesion.php'; ?>
    <style>
        /* Estilos CSS */
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: linear-gradient(to bottom right, #007bff, #ff69b4);
            font-family: Arial, sans-serif;
        }

        .formulario-container {
            width: 350px;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .formulario-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }

        .formulario-container label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        .formulario-container input[type="text"],
        .formulario-container input[type="number"],
        .formulario-container textarea {
            width: 90%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-decoration: none;
        }

        .formulario-container input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .formulario-container input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: red;
            margin-top: 5px;
            font-size: 0.8em;
        }

        /* Estilos para el botón de regresar */
        .btn-regresar {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-align: center;
            text-decoration: none;
            display: block;
            width: 100%;
            margin-top: 10px;
        }

        .btn-regresar:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="formulario-container">
        <h2>Agregar Promociones</h2>
        <!-- Div para mostrar mensajes de error -->
        <div id="error-message" class="error-message"></div>
        <form id="agregarPromocionForm" action="subir_promocion.php" method="POST" enctype="multipart/form-data">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre">
            <!--label for="codigo">Código:</label-->
            <!--input type="text" name="codigo" id="codigo" onblur="verificarCodigo()"-->
            <!--div id="codigo-disponible"></div--> 
            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen" id="imagen">
            <input type="hidden" name="submit" value="1"> <!-- Campo oculto para indicar que el formulario se ha enviado -->
            <input type="submit" value="Agregar Producto">
            <button class="btn-regresar" onclick="window.location.href = 'lista_promociones.php';">Regresar al listado</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
    // Función para validar campos
    function validarCampos() {
        var nombre = $('#nombre').val();
        var imagen = $('#imagen').val();

        // Verificar si algún campo está vacío
        if (nombre.trim() === '') {
            $('#error-message').text('Por favor ingresa un nombre.');
            return false;
        }

        // Verificar si se ha seleccionado una imagen
        if (imagen.trim() === '') {
            $('#error-message').text('Por favor selecciona una imagen.');
            return false;
        }

        return true; // Permitir el envío del formulario si la validación es exitosa
    }

    // Agregar evento submit al formulario
    $('#agregarPromocionForm').submit(function(event) {
        // Validar campos antes de enviar el formulario
        if (!validarCampos()) {
            event.preventDefault(); // Evitar envío del formulario si la validación falla
            // Ocultar mensaje de error después de 5 segundos
            setTimeout(function() {
                $('#error-message').text('');
            }, 5000);
        }
    });
});

    </script>
</body>
</html>
