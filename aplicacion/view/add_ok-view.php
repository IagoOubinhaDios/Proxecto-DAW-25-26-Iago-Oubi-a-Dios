<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inserción correcta</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>
<body>

<?php
$entidad = $data[0] ?? 'elemento';
?>
<?php include "view/componentes/header.php"; ?>
<p><?php echo $entidad; ?></strong> añadido exitosamente.</p>

<?php include "view/componentes/footer.php"; ?>
</body>
</html>