<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo comentario</title>
</head>
<body>

<h1>Añadir comentario</h1>

<form method="POST" action="index.php?controller=ComentarioController&action=addComentario">

    <p>Contenido:</p>
    <textarea name="contenido"></textarea>

    <p>Puntuación (1-10): <input type="number" name="puntuacion" min="1" max="10"></p>

    <p>ID Usuario: <input type="number" name="id_usuario"></p>
    <p>ID Animal: <input type="number" name="id_animal"></p>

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