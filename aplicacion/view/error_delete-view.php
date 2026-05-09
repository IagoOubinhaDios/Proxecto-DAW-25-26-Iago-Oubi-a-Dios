<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error al eliminar</title>
</head>
<body>

<h1>Error al eliminar</h1>

<?php
if (!empty($datos)) {

    foreach ($datos as $error) {

        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<p>
    No se pudo completar la eliminación.
</p>

</body>
</html>