<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo refugio</title>

    <link rel="stylesheet" href="/view/css/add_refugio.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Añadir refugio</h1>

    <?php include "view/componentes/informacion.php"; ?>

    <form method="POST" action="/refugios" enctype="multipart/form-data">

        <input type="text" name="nombre">

        <input type="text" name="descripcion">

        <input type="email" name="email">

        <input type="text" name="telefono">

        <input type="text" name="direccion">

        <input type="text" name="ciudad">

        <input type="text" name="provincia">

        <input type="text" name="comunidad">

        <input type="file" name="fotografia" accept="image/*">

        <button type="submit">
            Enviar
        </button>

    </form>

    <?php if (!empty($errores)): ?>

        <?php foreach ($errores as $error): ?>

            <p style="color:red;">
                <?= $error ?>
            </p>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="/refugios">
        Volver
    </a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>