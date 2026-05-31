<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo refugio</title>

    <link rel="stylesheet" href="/view/css/add_refugio.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Añadir refugio</h1>

    <?php include "view/componentes/informacion.php"; ?>

    <main class="contenedor-formulario">

        <form class="formulario-refugio" method="POST" action="/refugios" enctype="multipart/form-data">

            <div class="campo">

                <label for="nombre">
                    Nombre del refugio
                </label>

                <input id="nombre" type="text" name="nombre" required>

            </div>

            <div class="campo">

                <label for="descripcion">
                    Descripción
                </label>

                <textarea id="descripcion" name="descripcion" rows="4"></textarea>

            </div>

            <div class="campo">

                <label for="email">
                    Correo electrónico
                </label>

                <input id="email" type="email" name="email" required>

            </div>

            <div class="campo">

                <label for="telefono">
                    Teléfono
                </label>

                <input id="telefono" type="text" name="telefono">

            </div>

            <div class="campo">

                <label for="direccion">
                    Dirección
                </label>

                <input id="direccion" type="text" name="direccion" required>

            </div>

            <div class="campo">

                <label for="ciudad">
                    Ciudad
                </label>

                <input id="ciudad" type="text" name="ciudad" required>

            </div>

            <div class="campo">

                <label for="provincia">
                    Provincia
                </label>

                <input id="provincia" type="text" name="provincia" required>

            </div>

            <div class="campo">

                <label for="comunidad">
                    Comunidad autónoma
                </label>

                <input id="comunidad" type="text" name="comunidad" required>

            </div>

            <div class="campo">

                <label for="fotografia">
                    Fotografía
                </label>

                <input id="fotografia" type="file" name="fotografia" accept="image/*">

            </div>

            <button class="boton-principal" type="submit">

                Crear refugio

            </button>

        </form>

        <a class="boton-volver" href="/refugios">

            Volver

        </a>

    </main>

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