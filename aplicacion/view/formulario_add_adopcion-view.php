<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva adopción</title>
</head>
<body>

<h1>Añadir adopción</h1>

<form method="POST" action="index.php?controller=AdopcionController&action=addAdopcion">

    <p>
        Fecha adopción:
        <input type="datetime-local" name="fecha_adopcion">
    </p>

    <p>
        Observaciones:
        <textarea name="observaciones"></textarea>
    </p>

    <p>
        ID Usuario:
        <input type="number" name="id_usuario">
    </p>

    <p>
        ID Animal:
        <input type="number" name="id_animal">
    </p>

    <p>
        ID Refugio:
        <input type="number" name="id_refugio">
    </p>

    <p>
        ID Solicitud:
        <input type="number" name="id_solicitud">
    </p>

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