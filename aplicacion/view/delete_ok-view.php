<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminación correcta</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>
<body>
<?php include "view/componentes/header.php"; ?>
<h1>Eliminación realizada</h1>

<?php
if (!empty($datos)) {

    echo "<p>";
    echo $datos[0] . " eliminada correctamente.";
    echo "</p>";
}
?>

<?php include "view/componentes/footer.php"; ?>

</body>
</html>