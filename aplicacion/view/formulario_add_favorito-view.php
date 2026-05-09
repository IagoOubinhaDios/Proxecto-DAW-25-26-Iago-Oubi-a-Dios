<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo favorito</title>
</head>
<body>

<h1>Añadir favorito</h1>

<form method="POST"
      action="index.php?controller=FavoritoController&action=addFavorito">

    <p>
        ID Usuario:
        <input type="number" name="id_usuario">
    </p>

    <p>
        ID Animal:
        <input type="number" name="id_animal">
    </p>

    <p>
        Fecha:
        <input type="date" name="fecha">
    </p>

    <button type="submit">
        Enviar
    </button>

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