<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error obteniendo lista</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>
<body>
    <?php include "view/componentes/header.php"; ?>
    <h1>Se ha producido un error</h1>

    <p>
        <a href="javascript:history.back()">
            Volver atrás
        </a>
    </p>
    <?php include "view/componentes/footer.php"; ?>
</body>
</html>