<?php
// Incluir el archivo de sesión para iniciar la sesión y verificarla
include('sesion.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MelodyShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        .menu {
            background-color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            list-style: none;
            padding: 0;
        }
        
        .menu-item {
            font-size: 24px; /* Ajusta el tamaño del texto según tu necesidad */
            margin: 0 10px;
            position: relative;
        }
        
        .menu-item a {
            color: black;
            text-decoration: none;
            padding: 10px;
        }
        
        .menu-item a:hover {
            background-color: rgba(255, 192, 203, 0.5); /* Rosita transparente */
        }
        
        .current {
            background-color: rgba(255, 192, 203, 0.5); /* Rosita transparente */
        }

        .logo img {
            height: 100px; /* Ajusta la altura según tu necesidad */
        }

        .branding {
            font-family: 'Arial', sans-serif;
            font-size: 24px; /* Ajusta el tamaño del texto según tu necesidad */
            font-weight: bold;
            color: black;
            position: relative;
            padding: 10px;
        }

        .branding::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 2px;
            background-color: white; /* Color de la barra blanca */
            bottom: 0;
            left: 0;
        }
    </style>
</head>
<body>
    <ul class="menu">
    
        <li class="menu-item logo"><img src="Logo_melodyshop.png" alt="Logo"></li>
        <li class="menu-item branding">My MelodyShop</li>
        <li class="menu-item"><a href="/Proyecto/home.php" class="home">Home</a></li>
        <li class="menu-item"><a href="/Proyecto/productos.php" class="productos">Productos</a></li>
        <li class="menu-item"><a href="/Proyecto/contacto.php" class="contacto">Contacto</a></li>
        <li class="menu-item"><a href="/Proyecto/carrito1.php" class="carrito">Carrito</a></li>
        <?php
            // Verificar si el nombre de usuario está establecido en la sesión
            if (isset($_SESSION["nombre_usuario"])) {
                // Mostrar el nombre del usuario y el enlace para cerrar sesión
                echo '<li class="menu-item">Bienvenido, ' . $_SESSION["nombre_usuario"] . '</li>';
                echo '<li class="menu-item"><a href="/Proyecto/salir.php">CERRAR SESIÓN</a></li>';
            } else {
                // Mostrar 'Invitado' y un enlace para iniciar sesión
                echo '<li class="menu-item">Invitado</li>';
                echo '<li class="menu-item"><a href="/Proyecto/index.php">Iniciar Sesión</a></li>';
            }
            ?>
    </ul>

    <script>
        // Obtener la URL de la página actual
        var currentUrl = window.location.href;

        // Obtener todos los elementos de menú
        var menuItems = document.querySelectorAll('.menu-item');

        // Iterar sobre los elementos de menú
        menuItems.forEach(function(item) {
            var link = item.querySelector('a');

            // Comprobar si la URL actual coincide con el enlace del menú
            if (link.getAttribute('href') === currentUrl) {
                item.classList.add('current'); // Agregar clase 'current' para resaltarlo
            }
        });
    </script>
</body>
</html>
