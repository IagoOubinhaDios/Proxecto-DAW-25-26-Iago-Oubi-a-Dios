
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo animal</title>
</head>
<body>

<h1>Añadir animal</h1>

<form method="POST">
    <p>Nombre: <input type="text" name="nombre"></p>
    <p>Especie: <input type="text" name="especie"></p>
    <p>Raza: <input type="text" name="raza"></p>
    <p>Sexo: <input type="text" name="sexo"></p>
    <p>Edad: <input type="number" name="edad"></p>
    <p>Tamaño: <input type="number" name="tamano"></p>
    <p>Peso: <input type="number" name="peso" step="0.01"></p>
    <p>Descripción: <input type="text" name="descripcion"></p>
    <p>ID Estado: <input type="text" name="id_estado"></p>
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