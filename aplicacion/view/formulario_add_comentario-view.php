<?php
$id_animal = $data['id_animal'];
$id_usuario = $_SESSION['usuario']['id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo comentario</title>
</head>
<body>

<h1>Añadir comentario</h1>

<form method="POST" action="index.php?controller=ComentarioController&action=addComentario&id_animal=<?=$id_animal?>&id_usuario=<?=$id_usuario?>">

    <p>Contenido:</p>
    <textarea name="contenido"></textarea>

    <p>Puntuación (0-5): <input type="number" name="puntuacion" min="0" max="5"></p>

    <!-- <p>ID Usuario: <input type="number" name="id_usuario"></p> -->
    <!-- <p>ID Animal: <input type="number" name="id_animal"></p> -->

    <button type="submit">Enviar</button>
</form>

<?php
if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<p><a href="index.php?controller=AnimalController&action=show&id=<?=$id_animal?>">Volver</a></p>

</body>
</html>