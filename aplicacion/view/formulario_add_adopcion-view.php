<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva adopción</title>
</head>
<body>

<h1>Nueva solicitud de adopción</h1>

<?php
if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<form method="POST" action="index.php?controller=AdopcionController&action=addAdopcion&id_animal=<?= $_GET['id_animal'] ?>&id_usuario=<?= $_SESSION['usuario']['id'] ?>">

    <!-- <p>
        ID Estado:
        <input type="number" name="id_estado">
    </p> -->

    <p>
        Mensaje:
        <textarea name="mensaje"></textarea>
    </p>

    <p>
        Nombre:
        <input type="text" name="nombre">
    </p>

    <p>
        Apellidos:
        <input type="text" name="apellidos">
    </p>

    <p>
        Email:
        <input type="email" name="email">
    </p>

    <p>
        Teléfono:
        <input type="text" name="telefono">
    </p>

    <p>
        Dirección:
        <input type="text" name="direccion">
    </p>

    <p>
        Código postal:
        <input type="text" name="codigo_postal">
    </p>

    <p>
        Fecha:
        <input type="datetime-local" name="fecha">
    </p>

    <!-- <p>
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
    </p> -->

    <button type="submit">Enviar</button>

</form>

<p><a href="index.php?controller=AnimalController&action=show&id=<?=$_GET['id_animal']?>">Volver</a></p>

</body>
</html>