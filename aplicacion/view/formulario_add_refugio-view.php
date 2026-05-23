<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo refugio</title>
</head>
<body>

<h1>Añadir refugio</h1>

<form method="POST" action="index.php?controller=RefugioController&action=addRefugio">

    <p>Nombre: <input type="text" name="nombre"></p>
    <p>Descripción: <input type="text" name="descripcion"></p>
    <p>Email: <input type="email" name="email"></p>
    <p>Teléfono: <input type="text" name="telefono"></p>
    <p>Dirección: <input type="text" name="direccion"></p>
    <p>Ciudad: <input type="text" name="ciudad"></p>
    <p>Provincia: <input type="text" name="provincia"></p>
    <p>Comunidad: <input type="text" name="comunidad"></p>

    <button type="submit">Enviar</button>
</form>

<?php
if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<a href="index.php?controller=RefugioController&action=index">Volver</a>

</body>
</html>