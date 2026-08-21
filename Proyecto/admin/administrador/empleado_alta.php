<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar empleado</title>
    <?php include '../sesion.php'; ?>
    <style>
        /* Estilos CSS */
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 150vh;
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
        .formulario-container input[type="email"],
        .formulario-container input[type="password"],
        .formulario-container select {
            width: 90%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-decoration: none;
        }

        .formulario-container input[type="submit"],
        .formulario-container .boton-cancelar {
            width: 90%;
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

        .formulario-container input[type="submit"]:hover,
        .formulario-container .boton-cancelar:hover {
            background-color: #0056b3;
        }
        
        .boton-cancelar {
            background-color: #dc3545;
            margin-top: 10px;
        }

        .error-message {
            color: red;
            margin-top: 5px;
            font-size: 0.8em;
            text-align: center;
        }

        .error-message.correo {
            margin-top: 0;
        }

        .boton-agregar_alta {
            width: 90%;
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

        .boton-agregar_alta:hover {
            background-color: #035ab8;
        }
    </style>
</head>
<body>
    <div class="formulario-container">
        <h2>Agregar empleado</h2>
        <!-- Div para mostrar mensajes de error -->
        <div id="error-message" class="error-message"></div>
        <form id="editarEmpleadoForm" action="agregar_empleado.php" method="POST" onsubmit="return validarFormulario()" enctype="multipart/form-data">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" >
            <label for="apellidos">Apellidos:</label>
            <input type="text" name="apellidos" id="apellidos">
            <label for="correo">Correo:</label>
            <input type="email" name="correo" id="correo" onBlur="validarCorreo()">
            <div id="error-correo" class="error-message correo"></div>
            <label for="pass">Contraseña:</label>
            <input type="password" name="pass" id="pass">
            <label for="rol">Rol:</label>
            <select name="rol" id="rol" >
                <option value="0">Selecciona</option>
                <option value="1">Gerente</option>
                <option value="2">Ejecutivo</option>
            </select>
            <label for="foto">Foto de perfil:</label>
            <input type="file" name="foto" id="foto">
            <input type="submit" name="submit" value="Agregar empleado" class="boton-agregar_alta" onclick="return validarCampos()">
            <!-- Botón para regresar a la tabla de empleados -->
            <a href="empleados_lista.php" class="boton-cancelar">Regresar al listado</a>
        </form>
    </div>

    <script src="../jquery-3.3.1.min.js"></script>
    <script>
        function validarCampos() {
            var nombre = document.getElementById('nombre').value;
            var apellidos = document.getElementById('apellidos').value;
            var correo = document.getElementById('correo').value;
            var pass = document.getElementById('pass').value;
            var rol = document.getElementById('rol').value;
            var foto = document.getElementById('foto').value;

            if (nombre === '' || apellidos === '' || correo === '' || pass === '' || rol === '0' ) {
                $('#error-message').text('Faltan campos por llenar');
                setTimeout(function() {
                    $('#error-message').text('');
                }, 5000);
                return false;
            }
            return true;
        }

        function validarCorreo() {
            var correo = $('#correo').val();
            $.ajax({
                url: 'validar_correo.php',
                method: 'POST',
                data: { correo: correo },
                success: function(response) {
                    if (response === 'existe') {
                        $('#error-correo').text('El correo ' + correo + ' ya existe.');
                        // Limpiar el campo de correo
                        $('#correo').val('');
                        setTimeout(function() {
                            $('#error-correo').text('');
                        }, 5000);
                    }
                }
            });
        }
    </script>
</body>
</html>
