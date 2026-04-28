<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo usuario</title>
</head>
<body>

<h1>Añadir usuario</h1>

<form method="POST" action="index.php?controller=UsuarioController&action=addUsuario">

    <p>Nombre: <input type="text" name="nombre"></p>
    <p>Apellidos: <input type="text" name="apellidos"></p>
    <p>Email: <input type="email" name="email"></p>
    <p>Contraseña: <input type="password" name="contrasena"></p>
    <p>Teléfono: <input type="text" name="telefono"></p>
    <p>Localización: <input type="text" name="localizacion"></p>
    <p>Tipo usuario: <input type="text" name="tipo_usuario"></p>
    <p>Estado: <input type="text" name="estado"></p>

    <button type="submit">Enviar</button>
</form>

<?php
if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

</body>
</html>