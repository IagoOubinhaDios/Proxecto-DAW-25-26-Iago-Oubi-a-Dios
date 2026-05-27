<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Error al actualizar</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>

    <?php include "view/componentes/header.php"; ?>
    <h1>Error al actualizar la adopción</h1>

    <?php if (!empty($data)): ?>

        <ul>

            <?php foreach ($data as $error): ?>

                <li style="color:red;">
                    <?= $error ?>
                </li>

            <?php endforeach; ?>

        </ul>

    <?php else: ?>

        <p style="color:red;">
            Ha ocurrido un error inesperado.
        </p>

    <?php endif; ?>

    <p>
        <a href="javascript:history.back()">
            Volver atrás
        </a>
    </p>

    <?php include "view/componentes/footer.php"; ?>
</body>

</html>