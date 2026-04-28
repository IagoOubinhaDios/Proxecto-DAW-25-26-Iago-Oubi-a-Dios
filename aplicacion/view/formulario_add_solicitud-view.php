<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva solicitud</title>
</head>
<body>

<h1>Añadir solicitud</h1>

<form method="POST" action="index.php?controller=SolicitudController&action=addSolicitud">

    <p>Estado: <input type="text" name="estado"></p>

    <p>Mensaje:</p>
    <textarea name="mensaje"></textarea>

    <p>Nombre: <input type="text" name="nombre"></p>
    <p>Apellidos: <input type="text" name="apellidos"></p>
    <p>Email: <input type="email" name="email"></p>
    <p>Teléfono: <input type="text" name="telefono"></p>
    <p>Dirección: <input type="text" name="direccion"></p>
    <p>Código postal: <input type="text" name="codigo_postal"></p>

    <p>Fecha cita: <input type="text" name="fecha_cita"></p>

    <p>ID Usuario: <input type="number" name="id_usuario"></p>
    <p>ID Animal: <input type="number" name="id_animal"></p>
    <p>ID Refugio: <input type="number" name="id_refugio"></p>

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