<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            height: 90vh;
            background-image: linear-gradient(to bottom right, #007bff, #ff69b4);
            font-family: Arial, sans-serif;
        }
        
        .container {
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        h2 {
            color: #007bff;
            text-align: center;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        .button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Iniciar sesión</h2>
        <!-- Div para mostrar mensajes de error -->
        <div id="error-message" class="error-message"></div>
        <form id="loginForm" action="procesar_login.php" method="POST" onsubmit="return validarCampos()">
            <label for="correo">Correo:</label>
            <input type="email" name="correo" id="correo">
            <label for="pass">Contraseña:</label>
            <input type="password" name="pass" id="pass">
            <input type="submit" name="submit" value="Iniciar sesión" class="button">
        </form>
    </div>

    <!-- Scripts JS (puedes mantener los scripts existentes o añadir nuevos) -->
    <script src="/proyecto/admin/jquery-3.3.1.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#loginForm').submit(function(event) {
            event.preventDefault(); // Evitar envío tradicional del formulario

            var correo = $('#correo').val();
            var pass = $('#pass').val();

            if (correo.trim() === '' || pass.trim() === '') {
                $('#error-message').text('Por favor, completa todos los campos.');
                setTimeout(function() {
                    $('#error-message').text('');
                }, 3000);
                return false; // Detener el envío del formulario si los campos están vacíos
            }

            $.ajax({
                url: 'procesar_login.php',
                method: 'POST',
                data: { correo: correo, pass: pass, submit: true },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Redireccionar a bienvenido.php si la validación es exitosa
                        window.location.href = response.redirect;
                    } else {
                        // Mostrar mensaje de error si la validación falla
                        $('#error-message').text(response.message);
                        // Ocultar el mensaje después de 3 segundos
                        setTimeout(function() {
                            $('#error-message').text('');
                        }, 3000);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    $('#error-message').text('Error en el servidor. Por favor, inténtalo de nuevo.');
                    // Ocultar el mensaje después de 3 segundos
                    setTimeout(function() {
                        $('#error-message').text('');
                    }, 3000);
                }
            });
        });
    });
    </script>
</body>
</html>
