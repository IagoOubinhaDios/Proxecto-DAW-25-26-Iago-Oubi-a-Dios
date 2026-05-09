<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminación correcta</title>
</head>
<body>

<h1>Eliminación realizada</h1>

<?php
if (!empty($datos)) {

    echo "<p>";
    echo $datos[0] . " eliminada correctamente.";
    echo "</p>";
}
?>

</body>
</html>