<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Contacto</title>
    <script src="/Proyecto/admin/jquery-3.3.1.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: left;
            align-items: center;
            min-height: 100vh;
            padding: 0 20px;
        }

        form {
            width: 100%;
            max-width: 400px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        label,
        input,
        textarea {
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
        }

        input[type="submit"] {
            background-color: #f98eaa;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #f0547f;
        }
    </style>
</head>
<body>
<!-- Inclusión del menú -->

<?php include 'menu_shop.php'; ?>

    <div class="container">
    <form id="formulario-contacto" action="enviar_email.php" method="post">
            <h2>Formulario de Contacto</h2>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
            
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" required>
            
            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo" required>
            
            <label for="comentario">Comentario:</label>
            <textarea id="comentario" name="comentario" rows="4" required></textarea>
            
            <input type="submit" value="Enviar">
        </form>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('formulario-contacto');
        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Evitar el envío del formulario por defecto

            var formData = new FormData(form);

            // Enviar la solicitud AJAX
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'enviar_email.php', true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        alert(xhr.responseText); // Mostrar el mensaje de respuesta
                        form.reset(); // Limpiar el formulario
                    } else {
                        alert('Error al enviar el mensaje. Por favor, inténtalo de nuevo más tarde.');
                    }
                }
            };
            xhr.send(formData);
        });
    });
</script>


    <!-- Inclusión del footer -->
    <?php include 'footer.php'; ?>
</body>
</html>
