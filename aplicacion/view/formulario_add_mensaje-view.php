<?php
$id_refugio = $data['id_refugio'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo mensaje</title>
</head>
<body>

<h1>Enviar mensaje</h1>

<form method="POST" action="index.php?controller=MensajeController&action=addMensaje&id_refugio=<?=$id_refugio?>&id_usuario=<?=$_SESSION['usuario']['id']?>">

    <p>Contenido:</p>
    <textarea name="contenido"></textarea>

    <!-- <p>ID Usuario: <input type="number" name="id_usuario"></p> -->

    <button type="submit">Enviar</button>
</form>

<?php
if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<p><a href="index.php?controller=RefugioController&action=show&id=<?=$id_refugio?>">Volver</a></p>

</body>
</html>