<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo historial de estado</title>
</head>
<body>

<h1>Añadir historial de estado</h1>

<form method="POST"
      action="index.php?controller=HistorialEstadoController&action=addHistorialEstado">

    <p>
        Estado:
        <input type="text" name="estado">
    </p>

    <p>
        Fecha cambio:
        <input type="date" name="fecha_cambio">
    </p>

    <p>
        ID Animal:
        <input type="number" name="id_animal">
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