<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario little ceaser</title>
    <link rel="stylesheet" href="formulario.css">
</head>
<header>
    <h1> Little caesars - Curso de PHP - 5to Laboratorio</h1>
</header> 
<body>
    <p>Crear un formulario con los siguientes campos: Nombre, Apellido, Correo Electronico y contraseña. Al enviar el formulario debe mostrar un mensaje de bienvenida.<p>
    <div>
        <!--Formulario de datos-->
        <form action="welcome.php" method="post">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre" required><br><br>

            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" required><br><br>

            <label for="email">Correo Electronico:</label>
            <input type="email" id="email" name="email" placeholder="Tucorreoexample@gmail.com" required><br><br>

            <label for="password">contraseña:</label>
            <input type="password" id="password" name="password" placeholder="Contraseña de la cuenta" required><br><br>

            <input type="submit" value="Enviar datos">
            <!--Submit es para botones / Value = mensajes el boton -->
        </form>
    </div>
<script src="formulario.js"></script>


    
</body>
</html>