<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page not found</title>
    <link rel="stylesheet" href="view/css/layout.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/mensaje.css?v=<?= time() ?>">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>
    <h1>La página no existe</h1>
    <?php include "view/componentes/footer.php"; ?>
    <a href="javascript:history.back()">Volver</a>
</body>

</html>