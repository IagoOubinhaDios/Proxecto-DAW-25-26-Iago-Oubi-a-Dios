<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva notificación</title>
    <link rel="stylesheet" href="view/css/layout.css">
</head>
<body>
    <?php include "view/componentes/header.php"; ?>

<h1>Añadir notificación</h1>

<form method="POST"
      action="index.php?controller=NotificacionController&action=addNotificacion&id_usuario=<?=$_SESSION['usuario']['id']?>">

    <p>
        Tipo:
        <input type="text" name="tipo">
    </p>

    <p>
        Mensaje:
        <textarea name="mensaje"></textarea>
    </p>

    <p>
        Leída:
        <select name="leida">
            <option value="">Seleccione</option>
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select>
    </p>

    <p>
        Fecha:
        <input type="date" name="fecha">
    </p>

    <!-- <p>
        ID Usuario:
        <input type="number" name="id_usuario">
    </p> -->

    <button type="submit">Enviar</button>

</form>

<?php
if (!empty($errores)) {

    foreach ($errores as $error) {

        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<?php include "view/componentes/footer.php"; ?>

</body>
</html>