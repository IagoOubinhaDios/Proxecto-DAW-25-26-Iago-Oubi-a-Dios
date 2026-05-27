<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Error al añadir</title>

    <link rel="stylesheet"
        href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main>

        <h1>Error al añadir</h1>

        <p>

            <?= $data[0] ?? 'Ha ocurrido un error' ?>

        </p>

        <p>

            <a href="javascript:history.back()">

                Volver atrás

            </a>

        </p>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>